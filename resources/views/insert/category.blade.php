<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Data Category</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

    <form action="{{ route('post.insert.category') }}" method="post">
        {{-- form dengan method post yang nanti akan mengarahkan ke route post.insert.category --}}
        @csrf
        {{-- csrf adalah mekanisme keamanan website supaya terhindar dari serangan csrf attack --}}

        <div class="">
            <div class="">
                <label for="category_id">Category ID</label>
            </div>
            <div class="">
                <input type="text" name="category_id" id="category_id">
            </div>
            @error('category_id')
                <div class="">{{ $message }}</div>
            @enderror
            {{-- error jika input tidak sesuai dengan validate yang di setting --}}
        </div>

        <div class="">
            <div class="">
                <label for="nama_category">Nama Category</label>
            </div>
            <div class="">
                <input type="text" name="nama_category" id="nama_category">
            </div>
            @error('nama_category')
                <div class="">{{ $message }}</div>
            @enderror
            {{-- error jika input tidak sesuai dengan validate yang di setting --}}
        </div>

        <button type="submit">Kirim</button>
    </form>

</body>
</html>
