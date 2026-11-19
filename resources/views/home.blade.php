<x-layout>
    <x-slot:title>
        Home feed
    </x-slot:title>
    <div class="max-w-2xl mx-auto">
        <div class="card bg-base-100 shadow mb-6">
            <div class="card-body">
                <form action="/chirps" method="post">
                    @csrf
                    <fieldset class="fieldset">
                        <label for="message" class="fieldset-legend">What's on your mind?</label>
                        <textarea
                            name="message"
                            id="message"
                            rows="4"
                            maxlength="255"
                            placeholder="Share a chirp..."
                            class="textarea w-full resize-none text-base @error('message') textarea-error @enderror"
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="card-actions justify-end mt-2">
                        <button type="submit" class="btn btn-primary btn-sm">Chirp</button>
                    </div>
                </form>
            </div>
        </div>
        @forelse ($chirps as $chirp)
            <x-chirp :chirp="$chirp"/>
        @empty
            <div class="hero py-12">
                    <div class="hero-content text-center">
                        <div>
                            <svg class="mx-auto h-12 w-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="mt-4 text-base-content/60">No chirps yet. Be the first to chirp!</p>
                        </div>
                    </div>
                </div>
        @endforelse
    </div>
</x-layout>