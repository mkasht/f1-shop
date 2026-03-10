<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->only(['admin', 'addCategory', 'dellCategory', 'addProduct', 'updateProduct', 'deleteProduct']);
    }

    /**
     * Show home page.
     */
    public function index()
    {
        // Берем первые 3-4 товара для слайдера
        $array = DB::table('catalog')
            ->select('image', 'name')
            ->limit(4)
            ->get();
        
        return view('home', compact('array'));
    }

    /**
     * Show catalog page with filtering.
     */
    public function catalog(Request $request)
    {
        $query = DB::table('catalog');
        
        // Сортировка
        if ($request->filled('filtr')) {
            if ($request->filtr == 'costFiltr') {
                $query->orderBy('cost', 'asc');
            } else {
                $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('cost', 'asc');
        }

        // Фильтр по категории
        if ($request->filled('category_id') && $request->category_id != 'all') {
            $query->where('category_id', $request->category_id);
        }

        $array = $query->get();
        $categories = DB::table('category')->get();
        
        return view('catalog', compact('array', 'categories'));
    }

    /**
     * Show cart page.
     */
    public function cart($id)
    {
        $cart = DB::table('catalog')->where('id_products', $id)->first();
        
        return view('cart', compact('cart'));
    }

    /**
     * Show admin page.
     */
    public function admin()
    {
        $categories = DB::table('category')->get();
        $products = DB::table('catalog')->get();
        
        return view('admin', compact('categories', 'products'));
    }

    /**
     * Add category.
     */
    public function addCategory(Request $request)
    {
        $request->validate([
            'nameCategory' => 'required|unique:category,name'
        ]);

        DB::table('category')->insert([
            'name' => $request->nameCategory
        ]);

        return back()->with('messageAddCategory', 'Категория успешно добавлена!');
    }

    /**
     * Delete category.
     */
    public function dellCategory(Request $request)
    {
        DB::table('category')->where('category_id', $request->category_id)->delete();
        
        return back()->with('messageDellCategory', 'Категория успешно удалена!');
    }

    /**
     * Add product.
     */
    public function addProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric',
            'category_id' => 'required|exists:category,category_id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Загрузка изображения
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('public/assets/img'), $imageName);
        $imagePath = 'public/assets/img/' . $imageName;

        DB::table('catalog')->insert([
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'image' => $imagePath
        ]);

        return back()->with('messageAddProduct', 'Товар успешно добавлен!');
    }

    /**
     * Update product.
     */
    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric',
            'category_id' => 'required|exists:category,category_id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id
        ];

        // Если загружено новое изображение
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('public/assets/img'), $imageName);
            $data['image'] = 'public/assets/img/' . $imageName;
        }

        DB::table('catalog')->where('id_products', $id)->update($data);

        return back()->with('messageUpdateProduct', 'Товар успешно обновлен!');
    }

    /**
     * Delete product.
     */
    public function deleteProduct($id)
    {
        DB::table('catalog')->where('id_products', $id)->delete();
        
        return back()->with('messageDeleteProduct', 'Товар успешно удален!');
    }

        /**
     * Show user profile.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    /**
     * Update user profile.
     */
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
}