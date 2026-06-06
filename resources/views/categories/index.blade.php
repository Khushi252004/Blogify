@foreach($categories as $category)
    <a href="{{ route('categories.show_categories', $category->id) }}">
        {{ $category->name }}
    </a>
@endforeach
