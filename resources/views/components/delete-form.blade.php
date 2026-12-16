@props(['action'])

<form action="{{ $action }}"
      method="POST"
      class="inline-block"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="bg-red-600 text-white px-3 py-2 rounded-md
                   hover:bg-red-700 cursor-pointer">

        Delete

    </button>

</form>