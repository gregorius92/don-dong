    <section id="scene-5" class="reviews shell section">
        <div id="testimonials" class="section-head">
            <div>
                <span class="kicker">{{ __('messages.nav_testimonials') }}</span>
                <h2>{{ $en ? 'Customer stories' : 'Kata mereka' }}</h2>
            </div>
            <button class="btn" onclick="document.getElementById('review').showModal()">{{ $en ? 'Write a review' : 'Tulis ulasan' }}</button>
        </div>
        @if(session('success_testimonial'))
            <p role="status">{{ session('success_testimonial') }}</p>
        @endif
        <div class="review-grid">
            @forelse($testimonials->take(3) as $testimonial)
                <blockquote>
                    <span class="stars">{{ str_repeat('★', $testimonial->rating ?? 5) }}</span>
                    <p>“{{ $testimonial->translate('content') }}”</p>
                    <strong>{{ $testimonial->author_name }}</strong>
                    <small>{{ $testimonial->author_title }}</small>
                </blockquote>
            @empty
                <p class="range">{{ $en ? 'Be the first to review Don Dong.' : 'Jadilah yang pertama mengulas Don Dong.' }}</p>
            @endforelse
        </div>
    </section>
<dialog id="review" aria-labelledby="review-title">
    <form action="{{ route('testimonials.store') }}" method="post">
        @csrf
        <button type="button" class="close" aria-label="{{ $en ? 'Close' : 'Tutup' }}" onclick="this.closest('dialog').close()">×</button>
        <h3 id="review-title">{{ __('messages.review_modal_title') }}</h3>
        @foreach($errors->all() as $message)
            <p role="alert">{{ $message }}</p>
        @endforeach
        <label>{{ __('messages.review_modal_rating_label') }}
            <select name="rating">
                @foreach(range(5,1) as $score)
                    <option value="{{ $score }}" @selected(old('rating',5) == $score)>{{ $score }} / 5</option>
                @endforeach
            </select>
        </label>
        <label>{{ __('messages.review_modal_author_label') }}<input name="author" required maxlength="255" value="{{ old('author') }}"></label>
        <label>{{ __('messages.review_modal_content_label') }}<textarea name="content" required rows="4">{{ old('content') }}</textarea></label>
        <button class="btn">{{ __('messages.review_modal_submit') }}</button>
    </form>
</dialog>
@if($errors->any())
    <script>document.getElementById('review').showModal()</script>
@endif
