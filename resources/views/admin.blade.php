@extends('layouts.app')

@section('content')
<div class="admin-section">
    <div class="container">
        <h1 class="text-center mb-5">АДМИН ПАНЕЛЬ</h1>

        <!-- Управление категориями -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Добавление категории</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('addCategory') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="nameCategory" class="form-label">Название категории</label>
                                <input type="text" class="form-control" id="nameCategory" name="nameCategory" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Добавить</button>
                            @if(session('messageAddCategory'))
                                <p class="text-success mt-2">{{ session('messageAddCategory') }}</p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Удаление категории</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('dellCategory') }}">
                            @csrf
                            @method('DELETE')
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Выберите категорию</label>
                                <select class="form-select" name="category_id" required>
                                    @foreach($categories as $a)
                                        <option value="{{ $a->category_id }}">{{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Удалить</button>
                            @if(session('messageDellCategory'))
                                <p class="text-danger mt-2">{{ session('messageDellCategory') }}</p>
                            @endif
</form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Управление товарами -->
        <h2 class="text-center mb-4">УПРАВЛЕНИЕ ТОВАРАМИ</h2>

        <!-- Добавление товара -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Добавить новый товар</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('addProduct') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="name" class="form-label">Название товара</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="cost" class="form-label">Цена (₽)</label>
                            <input type="number" class="form-control" id="cost" name="cost" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="category_id" class="form-label">Категория</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                @foreach($categories as $a)
                                    <option value="{{ $a->category_id }}">{{ $a->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Изображение</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">Добавить товар</button>
                        </div>
                    </div>
                    @if(session('messageAddProduct'))
                        <p class="text-success mt-2">{{ session('messageAddProduct') }}</p>
                    @endif
                </form>
            </div>
        </div>

        <!-- Список товаров -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Список товаров</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Изображение</th>
                                <th>Название</th>
                                <th>Цена</th>
                                <th>Категория</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr id="product-row-{{ $product->id_products }}">
                                    <td>{{ $product->id_products }}</td>
                                    <td>
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->cost }} ₽</td>
                                    <td>
                                        @foreach($categories as $cat)
                                            @if($cat->category_id == $product->category_id)
                                                {{ $cat->name }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-primary" onclick="showEditForm({{ $product->id_products }})">
                                                <i class="bi bi-pencil"></i> Редактировать
                                            </button>
                                            <form action="{{ route('deleteProduct', $product->id_products) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить товар?')">
                                                    <i class="bi bi-trash"></i> Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Скрытая строка с формой редактирования -->
                                <tr id="edit-row-{{ $product->id_products }}" style="display: none;">
                                    <td colspan="6" class="bg-light">
                                        <div class="p-3">
                                            <h6 class="text-primary mb-3">Редактирование товара #{{ $product->id_products }}</h6>
                                            <form action="{{ route('updateProduct', $product->id_products) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="row">
                                                    <div class="col-md-3 mb-3">
                                                        <label for="edit_name_{{ $product->id_products }}" class="form-label">Название</label>
                                                        <input type="text" class="form-control" id="edit_name_{{ $product->id_products }}" name="name" value="{{ $product->name }}" required>
                                                    </div>
                                                    <div class="col-md-2 mb-3">
                                                        <label for="edit_cost_{{ $product->id_products }}" class="form-label">Цена</label>
                                                        <input type="number" class="form-control" id="edit_cost_{{ $product->id_products }}" name="cost" value="{{ $product->cost }}" required>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label for="edit_category_{{ $product->id_products }}" class="form-label">Категория</label>
                                                        <select class="form-select" id="edit_category_{{ $product->id_products }}" name="category_id" required>
                                                            @foreach($categories as $cat)
                                                                <option value="{{ $cat->category_id }}" {{ $cat->category_id == $product->category_id ? 'selected' : '' }}>
                                                                    {{ $cat->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2 mb-3">
                                                        <label for="edit_image_{{ $product->id_products }}" class="form-label">Изображение</label>
                                                        <input type="file" class="form-control" id="edit_image_{{ $product->id_products }}" name="image" accept="image/*">
                                                        <small class="text-muted">Оставьте пустым, чтобы не менять</small>
                                                    </div>
                                                    <div class="col-md-2 d-flex align-items-end gap-2">
                                                        <button type="submit" class="btn btn-success btn-sm w-100">Сохранить</button>
                                                        <button type="button" class="btn btn-secondary btn-sm w-100" onclick="hideEditForm({{ $product->id_products }})">Отмена</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showEditForm(id) {
    // Скрываем все формы редактирования
    document.querySelectorAll('[id^="edit-row-"]').forEach(function(row) {
        row.style.display = 'none';
    });
    
    // Показываем форму для текущего товара
    var editRow = document.getElementById('edit-row-' + id);
    if (editRow) {
        editRow.style.display = 'table-row';
    }
}

function hideEditForm(id) {
    var editRow = document.getElementById('edit-row-' + id);
    if (editRow) {
        editRow.style.display = 'none';
    }
}
</script>
@endsection