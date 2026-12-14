<aside class="card" style="padding:16px;">
  <form action="{{ route('browse.index') }}" method="get">
    <h3>Categories</h3>
    @foreach ($categories as $category)
      <label style="display:block;"><input type="checkbox" name="category" value="{{ $category->slug }}" {{ ($filters['category'] ?? '') === $category->slug ? 'checked' : '' }}> {{ $category->name }}</label>
    @endforeach
    <h3 style="margin-top:16px;">Price Range</h3>
    <input class="input" type="number" name="min_price" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}">
    <input class="input" type="number" name="max_price" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}" style="margin-top:8px;">
    <label style="display:block;margin-top:8px;"><input type="checkbox" name="free_only" value="1" {{ !empty($filters['free_only']) ? 'checked' : '' }}> Show Free Items Only</label>
    <h3 style="margin-top:16px;">Condition</h3>
    <select class="input" name="condition">
      <option value="">Any condition</option>
      <option value="new" {{ ($filters['condition'] ?? '') === 'new' ? 'selected' : '' }}>New</option>
      <option value="like_new" {{ ($filters['condition'] ?? '') === 'like_new' ? 'selected' : '' }}>Like New</option>
      <option value="good" {{ ($filters['condition'] ?? '') === 'good' ? 'selected' : '' }}>Good</option>
      <option value="fair" {{ ($filters['condition'] ?? '') === 'fair' ? 'selected' : '' }}>Fair</option>
    </select>
    <h3 style="margin-top:16px;">Date Posted</h3>
    <select class="input" name="date_posted">
      <option value="">Anytime</option>
      <option value="24h" {{ ($filters['date_posted'] ?? '') === '24h' ? 'selected' : '' }}>Last 24 hours</option>
      <option value="7d" {{ ($filters['date_posted'] ?? '') === '7d' ? 'selected' : '' }}>Last 7 days</option>
    </select>
    <button class="btn" type="submit" style="margin-top:16px;width:100%;">Apply Filters</button>
    <a href="{{ route('browse.index') }}" style="display:block;margin-top:8px;">Clear Filters</a>
  </form>
</aside>
