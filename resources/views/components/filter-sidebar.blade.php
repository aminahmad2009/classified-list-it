<aside class="card" style="padding:16px;">
  <form action="{{ route('browse.index') }}" method="get">
    @if (! empty($filters['q']))
      <input type="hidden" name="q" value="{{ $filters['q'] }}">
    @endif
    <h3>Categories</h3>
    @foreach ($categories as $category)
      <label style="display:block;"><input type="radio" name="category" value="{{ $category->slug }}" {{ ($filters['category'] ?? '') === $category->slug ? 'checked' : '' }}> {{ $category->name }}</label>
    @endforeach
    <label style="display:block;"><input type="radio" name="category" value="" {{ empty($filters['category']) ? 'checked' : '' }}> All Categories</label>
    <h3 style="margin-top:16px;">Price Range</h3>
    <p class="muted">$0 - $1000+</p>
    <input class="input" type="number" name="min_price" placeholder="Min" min="0" value="{{ $filters['min_price'] ?? '' }}">
    <input class="input" type="number" name="max_price" placeholder="Max" min="0" value="{{ $filters['max_price'] ?? '' }}" style="margin-top:8px;">
    <label style="display:block;margin-top:8px;"><input type="checkbox" name="free_only" value="1" {{ !empty($filters['free_only']) ? 'checked' : '' }}> Show Free Items Only</label>
    <h3 style="margin-top:16px;">Distance / Location</h3>
    <p class="muted">Within 15 miles of Chicago, IL</p>
    <select class="input" name="distance">
      <option value="">Any distance</option>
      <option value="5" {{ ($filters['distance'] ?? '') == '5' ? 'selected' : '' }}>Within 5 miles</option>
      <option value="10" {{ ($filters['distance'] ?? '') == '10' ? 'selected' : '' }}>Within 10 miles</option>
      <option value="15" {{ ($filters['distance'] ?? '') == '15' ? 'selected' : '' }}>Within 15 miles</option>
      <option value="25" {{ ($filters['distance'] ?? '') == '25' ? 'selected' : '' }}>Within 25 miles</option>
    </select>
    <h3 style="margin-top:16px;">Condition</h3>
    <select class="input" name="condition">
      <option value="">Any condition</option>
      @foreach (\App\Models\Listing::CONDITIONS as $condition)
        <option value="{{ $condition }}" {{ ($filters['condition'] ?? '') === $condition ? 'selected' : '' }}>{{ \App\Models\Listing::labelForCondition($condition) }}</option>
      @endforeach
    </select>
    <h3 style="margin-top:16px;">Seller Type</h3>
    <label style="display:block;"><input type="radio" name="seller_type" value="" {{ empty($filters['seller_type']) ? 'checked' : '' }}> All</label>
    <label style="display:block;"><input type="radio" name="seller_type" value="private" {{ ($filters['seller_type'] ?? '') === 'private' ? 'checked' : '' }}> Private Seller</label>
    <label style="display:block;"><input type="radio" name="seller_type" value="business" {{ ($filters['seller_type'] ?? '') === 'business' ? 'checked' : '' }}> Business</label>
    <label style="display:block;"><input type="radio" name="seller_type" value="verified" {{ ($filters['seller_type'] ?? '') === 'verified' ? 'checked' : '' }}> Verified Seller</label>
    <h3 style="margin-top:16px;">Date Posted</h3>
    <select class="input" name="date_posted">
      <option value="">Anytime</option>
      <option value="24h" {{ ($filters['date_posted'] ?? '') === '24h' ? 'selected' : '' }}>Last 24 hours</option>
      <option value="7d" {{ ($filters['date_posted'] ?? '') === '7d' ? 'selected' : '' }}>Last 7 days</option>
    </select>
    <button class="btn" type="submit" style="margin-top:16px;width:100%;">Apply Filters</button>
    <a href="{{ route('browse.index') }}" style="display:block;margin-top:8px;">Clear Filters</a>
  </form>
  <div style="margin-top:16px;">
    <h3>Livewire Filters</h3>
    @livewire('search-filters', ['filters' => $filters])
  </div>
</aside>
