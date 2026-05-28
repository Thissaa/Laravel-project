<x-layout> 
    <div class="card bg-neutral mt-6 p-6">
        <div>
            {{ $idea->description  }}
        </div>

        <div class="mt-6">
            <a href="/ideas/{{$idea->id}}/edit"
                class="btn btn-soft">
                Edit Idea
        </div>
    </div>
</x-layout>