<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Movie;
use App\Models\Genre;
use App\Models\Hall;
use App\Models\Session;
use App\Models\Booking;

class WebController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->only([
            'admin', 'addGenre', 'deleteGenre', 
            'addMovie', 'updateMovie', 'deleteMovie',
            'addHall', 'addSession'
        ]);
    }

    public function index()
    {
        $array = Movie::select('poster as image', 'title as name', 'id')
            ->latest()
            ->limit(4)
            ->get();
        
        return view('home', compact('array'));
    }

    public function catalog(Request $request)
    {
        $query = Movie::query();
        
        if ($request->filled('filtr')) {
            if ($request->filtr == 'costFiltr') {
                $query->orderBy('rating', 'desc');
            } else {
                $query->orderBy('title', 'asc');
            }
        } else {
            $query->orderBy('title', 'asc');
        }

        if ($request->filled('category_id') && $request->category_id != 'all') {
            $query->whereHas('genres', function($q) use ($request) {
                $q->where('genres.id', $request->category_id);
            });
        }

        $array = $query->with('genres')->get();
        $categories = Genre::all();
        
        return view('catalog', compact('array', 'categories'));
    }

    public function cart($id)
    {
        $movie = Movie::with(['genres', 'sessions.hall'])->findOrFail($id);
        $halls = Hall::all();
        
        return view('cart', compact('movie', 'halls'));
    }

    
    public function checkout($id)
    {
        $session = Session::with(['movie', 'hall.seats', 'bookings.seats'])->findOrFail($id);
        return view('checkout', compact('session'));
    }

    public function admin()
    {
        $categories = Genre::all();
        $products = Movie::with('genres')->latest()->get();
        $halls = Hall::all();
        $sessions = Session::with(['movie', 'hall'])->latest()->get();
        
        return view('admin', compact('categories', 'products', 'halls', 'sessions'));
    }

    public function addGenre(Request $request)
    {
        $request->validate([
            'nameCategory' => 'required|unique:genres,name'
        ]);

        Genre::create(['name' => $request->nameCategory]);
        return back()->with('messageAddCategory', 'Жанр успешно добавлен!');
    }

    public function deleteGenre($id)
    {
    $genre = Genre::findOrFail($id);
    
    if ($genre->movies()->count() > 0) {
        return back()->with('error', 'Нельзя удалить жанр, к которому привязаны фильмы!');
    }
    
    $genre->delete();
    return back()->with('messageDellCategory', 'Жанр успешно удален!');
    }

    public function addMovie(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric',
            'category_id' => 'required|exists:genres,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer',
            'year' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:10',
        ]);

        $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
        $request->image->move(public_path('public/assets/img'), $imageName);
        $imagePath = 'public/assets/img/' . $imageName;

        $movie = Movie::create([
            'title' => $request->name,
            'description' => $request->description,
            'poster' => $imagePath,
            'duration' => $request->duration,
            'year' => $request->year,
            'rating' => $request->rating,
        ]);

        $movie->genres()->attach($request->category_id);
        return back()->with('messageAddProduct', 'Фильм успешно добавлен!');
    }

    public function updateMovie(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:55',
            'cost' => 'nullable|numeric',
            'category_id' => 'required|exists:genres,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer',
            'year' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:10',
        ]);

        $movie = Movie::findOrFail($id);
        
        $data = [
            'title' => $request->name,
            'description' => $request->description,
            'duration' => $request->duration,
            'year' => $request->year,
            'rating' => $request->rating,
        ];

        if ($request->hasFile('image')) {
            if ($movie->poster && file_exists(public_path($movie->poster))) {
                unlink(public_path($movie->poster));
            }
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('public/assets/img'), $imageName);
            $data['poster'] = 'public/assets/img/' . $imageName;
        }

        $movie->update($data);
        $movie->genres()->sync([$request->category_id]);
        return back()->with('messageUpdateProduct', 'Фильм успешно обновлен!');
    }

    public function deleteMovie($id)
    {
        $movie = Movie::findOrFail($id);
        if ($movie->poster && file_exists(public_path($movie->poster))) {
            unlink(public_path($movie->poster));
        }
        $movie->delete();
        return back()->with('messageDeleteProduct', 'Фильм успешно удален!');
    }

    public function addHall(Request $request)
    {
        $request->validate([
            'hall_name' => 'required|string|max:255',
            'rows' => 'required|integer|min:1|max:20',
            'seats_per_row' => 'required|integer|min:1|max:50',
        ]);

        Hall::create([
            'name' => $request->hall_name,
            'rows' => $request->rows,
            'seats_per_row' => $request->seats_per_row,
        ]);

        $hall = Hall::latest()->first();
        for ($r = 1; $r <= $hall->rows; $r++) {
            for ($s = 1; $s <= $hall->seats_per_row; $s++) {
                $hall->seats()->create([
                    'row' => $r,
                    'number' => $s,
                    'is_vip' => ($r <= 2) ? 1 : 0
                ]);
            }
        }

        return back()->with('messageAddHall', 'Зал успешно добавлен!');
    }

    public function addSession(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'hall_id' => 'required|exists:halls,id',
            'start_time' => 'required|date|after:now',
            'price' => 'required|numeric|min:0',
        ]);

        $overlap = Session::where('hall_id', $request->hall_id)
            ->where(function($q) use ($request) {
                $movie = Movie::findOrFail($request->movie_id);
                $duration = $movie->duration ?? 120;
                $endTime = date('Y-m-d H:i:s', strtotime($request->start_time) + ($duration * 60));
                
                $q->whereBetween('start_time', [$request->start_time, $endTime])
                  ->orWhereRaw('? BETWEEN start_time AND DATE_ADD(start_time, INTERVAL 180 MINUTE)', [$request->start_time]);
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'В этом зале уже есть сеанс на это время!');
        }

        Session::create([
            'movie_id' => $request->movie_id,
            'hall_id' => $request->hall_id,
            'start_time' => $request->start_time,
            'price' => $request->price,
        ]);

        return back()->with('messageAddSession', 'Сеанс успешно добавлен!');
    }

   
    public function storeBooking(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:sessions,id',
            'seats' => 'required|array|min:1',
            'seats.*' => 'exists:seats,id'
        ]);
        
        $session = Session::findOrFail($request->session_id);
        $selectedSeats = $request->seats;
        
        $bookedSeats = DB::table('booking_seats')
            ->join('bookings', 'booking_seats.booking_id', '=', 'bookings.id')
            ->where('bookings.session_id', $session->id)
            ->where('bookings.status', '!=', 'cancelled')
            ->pluck('booking_seats.seat_id')
            ->toArray();
        
        foreach ($selectedSeats as $seatId) {
            if (in_array($seatId, $bookedSeats)) {
                return back()->with('error', 'Одно или несколько мест уже заняты!');
            }
        }
        
        $totalPrice = count($selectedSeats) * $session->price;
        
        $booking = Booking::create([
            'user_id' => Auth::id() ?? 1,
            'session_id' => $session->id,
            'status' => 'pending',
            'total_price' => $totalPrice,
        ]);
        
        $booking->seats()->attach($selectedSeats);
        
        return redirect()->route('order_success', $booking->id)->with('success', 'Бронь успешно создана!');
    }

  
    public function orderSuccess($id)
    {
        $booking = Booking::with(['session.movie', 'session.hall', 'seats'])->findOrFail($id);
        return view('order_success', compact('booking'));
    }

    public function profile()
{
    $user = Auth::user();
    
    $bookings = Booking::with(['session.movie', 'session.hall', 'seats'])
        ->where('user_id', $user->id)
        ->latest()
        ->get();
        
    return view('profile', compact('user', 'bookings'));
}

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->patronymic = $request->patronymic;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Профиль успешно обновлен!');
    }

        // Удалить зал
    public function deleteHall($id)
    {
        $hall = Hall::findOrFail($id);
        
        // Проверяем, есть ли сеансы в этом зале
        if ($hall->sessions()->count() > 0) {
            return back()->with('error', 'Нельзя удалить зал, в котором есть сеансы!');
        }
        
        // Удаляем все места в зале
        $hall->seats()->delete();
        // Удаляем зал
        $hall->delete();
        
        return back()->with('messageDeleteHall', 'Зал успешно удален!');
    }

    // Удалить сеанс
    public function deleteSession($id)
    {
        $session = Session::findOrFail($id);
        
        // Проверяем, есть ли бронирования
        if ($session->bookings()->count() > 0) {
            return back()->with('error', 'Нельзя удалить сеанс, на который есть бронирования!');
        }
        
        $session->delete();
        return back()->with('messageDeleteSession', 'Сеанс успешно удален!');
    }


}