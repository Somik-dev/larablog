<div class="blog_sidebar">
    <!-- Categories Card -->
    <div class="p-3 p-xl-4 border rounded-3 mb-3 shadow-sm bg-white">
        <div class="mb-3 border-bottom pb-2">
            <h5 class="fw-semibold mb-0 text-primary">📂 Categories</h5>
        </div>
        <ul class="list-unstyled mb-0">
            @foreach (getCategories() as $category)
                <li class="mb-2">
                    <a href="{{ route('category.show', $category->slug) }}"
                       class="d-block text-decoration-none text-dark py-1 px-2 rounded-2"
                       style="transition: background-color 0.2s;"
                       onmouseover="this.style.backgroundColor='#f8f9fa'"
                       onmouseout="this.style.backgroundColor='transparent'">
                        {{ $category->title }} <span class="text-muted">({{ $category->posts_count }})</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Latest Posts Card -->
    <div class="p-3 p-xl-4 border rounded-3 shadow-sm bg-white">
        <div class="mb-3 border-bottom pb-2">
            <h5 class="fw-semibold mb-0 text-primary">🕘 Latest Posts</h5>
        </div>
        <ul class="list-unstyled mb-0">
            @foreach (getLatestPosts() as $post)
                <li class="mb-2">
                    <a href="{{ route('blog.show', $post->slug) }}"
                       class="d-block text-decoration-none text-dark py-1 px-2 rounded-2"
                       style="transition: background-color 0.2s;"
                       onmouseover="this.style.backgroundColor='#f8f9fa'"
                       onmouseout="this.style.backgroundColor='transparent'">
                        {{ Str::limit($post->title, 60) }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

