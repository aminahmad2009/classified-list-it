<div class="card" style="padding:16px;">
  <div class="steps">
    <span class="{{ $step === 1 ? 'step-active' : '' }}">1. Category &amp; Title</span> &rarr;
    <span class="{{ $step === 2 ? 'step-active' : '' }}">2. Details &amp; Photos</span> &rarr;
    <span class="{{ $step === 3 ? 'step-active' : '' }}">3. Location &amp; Price</span> &rarr;
    <span class="{{ $step === 4 ? 'step-active' : '' }}">4. Publish</span>
  </div>
  @if ($step === 1)
    <div class="field"><label>Listing Title *</label><input class="input" wire:model="title" maxlength="100" placeholder="e.g. Trek Marlin 5 Mountain Bike - Medium Frame"><span class="muted">{{ strlen($title) }} / 100</span>@error('title')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label>Category *</label>
      <select class="input" wire:model="categoryId">
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}">{{ $category->name }}</option>
          @foreach ($subcategories->where('parent_id', $category->id) as $sub)
            <option value="{{ $sub->id }}">&nbsp;&nbsp;{{ $sub->name }}</option>
          @endforeach
        @endforeach
      </select>@error('categoryId')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field"><label>Condition *</label>
      <select class="input" wire:model="condition">
        <option value="new">New</option>
        <option value="like_new">Like New / Gently Used</option>
        <option value="very_good">Very Good</option>
        <option value="good">Good</option>
        <option value="fair">Fair</option>
      </select>
    </div>
  @elseif ($step === 2)
    <div class="field"><label>Upload Photos (Up to 10 photos - Free)</label>
      <input type="file" wire:model="photos" multiple accept="image/jpeg,image/png">
      <p class="muted">Supports JPG, PNG up to 10MB each. High-quality photos get 3x more views.</p>
      @if (count($photos))
        <ul>
          @foreach ($photos as $index => $photo)
            <li>{{ $photo->getClientOriginalName() }} {{ $index === $coverIndex ? '(Cover)' : '' }}
              <button type="button" wire:click="setCover({{ $index }})">Set as Cover</button>
              <button type="button" wire:click="removePhoto({{ $index }})">Remove</button>
            </li>
          @endforeach
        </ul>
      @endif
      @error('photos.*')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field"><label>Detailed Description *</label><textarea class="input" wire:model="description" rows="4"></textarea>@error('description')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label>Brand (optional)</label><input class="input" wire:model="brand"></div>
    <div class="field"><label>Model (optional)</label><input class="input" wire:model="model"></div>
  @elseif ($step === 3)
    <div class="field"><label>Price ($)</label><input class="input" type="number" min="0" step="1" wire:model="priceDollars" placeholder="180"></div>
    <label><input type="checkbox" wire:model="isFree"> Mark as FREE / Giveaway</label>
    <div class="field" style="margin-top:12px;"><label>Price Type</label>
      <select class="input" wire:model="priceType"><option value="sale">For Sale</option><option value="rent_monthly">Rent (per month)</option></select>
    </div>
    <div class="field"><label>Location / Neighborhood *</label><input class="input" wire:model="locationNeighbourhood" placeholder="Lincoln Park, Chicago, IL">@error('locationNeighbourhood')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label>City</label><input class="input" wire:model="locationCity"></div>
    <div class="field"><label>State</label><input class="input" wire:model="locationState"></div>
    <div class="field"><label>Phone Number (optional)</label><input class="input" wire:model="phone" placeholder="(312) 555-0192"></div>
    <div class="field"><label>Contact Method</label>
      <select class="input" wire:model="contactMethod"><option value="chat_and_phone">Allow both Chat and Phone calls</option><option value="chat_only">Chat only</option></select>
    </div>
    <label><input type="checkbox" wire:model="phoneVisible"> Show phone number on listing</label>
  @else
    <h2>Review Your Listing</h2>
    <p><strong>{{ $title }}</strong></p>
    <p><span class="price">{{ $isFree ? 'FREE' : ($priceDollars !== null ? '$' . number_format($priceDollars) : 'Contact seller') }}</span> &middot; {{ \App\Models\Listing::labelForCondition($condition) }}</p>
    <p>{{ $description }}</p>
    <p class="muted">{{ $locationNeighbourhood }}, {{ $locationCity }}, {{ $locationState }} &middot; {{ count($photos) }} photo(s)</p>
    <p class="muted">By posting, you agree to ListIt Terms of Service and Safety Guidelines. Listings are always 100% free.</p>
  @endif
  <div style="margin-top:16px;display:flex;gap:8px;">
    @if ($step > 1)
      <button class="btn btn-outline" type="button" wire:click="previousStep">Back</button>
    @endif
    @if ($step < 4)
      <button class="btn" type="button" wire:click="nextStep">Next: {{ $step === 1 ? 'Details and Photos' : ($step === 2 ? 'Location and Price' : 'Review and Publish') }}</button>
    @else
      <button class="btn btn-outline" type="button" wire:click="save('draft')">Save as Draft</button>
      <button class="btn" type="button" wire:click="save('publish')">Post My Free Listing Now</button>
    @endif
  </div>
</div>
