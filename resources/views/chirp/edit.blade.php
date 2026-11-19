@props(['chirp'])

<x-layout>
    <div class="max-w-2xl mx-auto">
        <div class="card bg-base-100 shadow mb-6">
            <div class="card-body">
                <form action="/chirps/{{ $chirp->id }}" method="post">
                    @csrf
                    @method('put')
                    <fieldset class="fieldset">
                        <label for="message" class="fieldset-legend">What's on your mind?</label>
                        <textarea
                            name="message"
                            id="message"
                            rows="4"
                            maxlength="255"
                            placeholder="Share a chirp..."
                            class="textarea w-full resize-none text-base @error('message') textarea-error @enderror"
                        >{{ $chirp->message }}</textarea>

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
</x-layout>