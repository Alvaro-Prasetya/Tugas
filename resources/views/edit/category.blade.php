<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Data Category</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10">

        @if (session('status'))
            <div class="p-5 bg-red-600 text-white rounded-sm my-3">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('post.edit.category') }}" method="post">
            {{-- form dengan method post yang nanti akan mengarahkan ke route post.edit.category --}}
            @csrf
            {{-- csrf adalah mekanisme keamanan website supaya terhindar dari CSRF attack--}}
            <div class="mb-2">
                <div class="mb-2">
                    <label for="category_id">Category ID</label>
                </div>
                <div>
                    <input type="text" name="category_id" id="category_id"
                    class="border border-black px-2 py-1 w-96" value="{{ $data->category_id }}" />
                </div>
                @error('category_id')
                    <div class="class-italic">**{{ $message }}**</div>
                @enderror
                {{-- error jika input tidak sesuai dengan valdate yang di setting --}}
            </div>
            <div class="mb-2">
                <div class="mb-2">
                    <label for="nama_category">Nama Category</label>
                </div>
                <div>
                    <input type="text" name="nama_category" id="category"
                    class="border border-black px-2 py-1 w-96" value="{{ $data->nama_category }}" />
                </div>
                @error('nama_category')
                    <div class="class-italic">**{{ $message }}**</div>
                @enderror
                {{-- error jika input tidak sesuai dengan valdate yang di setting --}}
            </div>
            <button type="submit" class="px-2 py-1 bg-blue-600 rounded-md">Kirim</button>
        </form>
</html>