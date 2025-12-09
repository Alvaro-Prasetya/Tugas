<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nama project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10">

    @if (session('status'))
        <div class="p-5 bg-green-600 text-white rounded-sm my-3">
            {{ session('status') }}
        </div>
    @endif
    {{-- ketika submit form nanti akan ada message status --}}

    <a class="px-2 py-1 bg-green-600 rounded-sm text-white" href="{{ route('insert.category') }}">
        Add Category
    </a>

    {{-- route ke form insert data category --}}
    <table class="my-5">
        <thead>
            <tr>
                <td class="border border-black px-2 py-1">No</td>
                <td class="border border-black px-2 py-1">Code</td>
                <td class="border border-black px-2 py-1">Nama Barang</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $items)
            <tr>
                <td class="border border-black px-2 py-1">{{ $data->firstItem() + $index }}</td>
                <td class="border border-black px-2 py-1">{{ $items->category_id }}</td>
                <td class="border border-black px-2 py-1">{{ $items->nama_category }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="my-5">
        <thead>
            <tr>
                <td class="border border-black px-2 py-1">No</td>
                <td class="border border-black px-2 py-1">Code</td>
                <td class="border border-black px-2 py-1">Nama Barang</td>
                <td class="border border-black px-2 py-1">Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $items)
            <tr>
                <td class="border border-black px-2 py-1">{{ $data->firstItem() + $index }}</td>
                <td class="border border-black px-2 py-1">{{ $items->category_id }}</td>
                <td class="border border-black px-2 py-1">{{ $items->nama_category }}</td>
                <td class="border border-black px-2 py-2">
                    <a class="px-2 py-1 rounded-sm shadow bg-blue-600 text-white"
                       href="{{ route('edit.category', $items->category_id) }}">
                        Edit
                    </a>
                    <form action="{{ route('delete.category', $items->category_id) }}" method="POST" class="inline-block"
                          onsubmit="return confirm('Hapus category ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2 py-1 rounded-sm shadow bg-red-600 text-white">
                            Delete
                        </button>
                    </form>
                    {{-- masukan ke route form edit nanti yang akan menangkap parameter id --}}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    

</body>
</html>
