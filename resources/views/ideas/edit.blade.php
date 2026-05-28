<x-layout>
    <form method="POST" action="/ideas/{{ $idea->id }}">
      @csrf
      @method('PATCH')

      <div class="col-span-full">
        <label for="description" class="block text-sm/6 font-medium text-white">Edit Idea</label>
        <div class="mt-2">
          <textarea id="description" name="description" rows="3" class="textarea w-full"
          >{{ $idea->description }}</textarea>
          <x-forms.error name="description" />
        </div>
        <p class="mt-3 text-sm/6 text-gray-400">Ideas.</p>
      </div>

      <div class="mt-6 flex items-center gap-x-6">
        <button type="submit" class="btn">
          Update
        </button>

        <button type="submit"
                form="delete-idea-form"
                class="btn btn-danger">
          Delete
        </button>
        
      </div>
    </form>

    <form id="delete-idea-form" method="POST" action="/ideas/{{ $idea->id }}">
      @csrf
      @method('DELETE')

</x-layout>