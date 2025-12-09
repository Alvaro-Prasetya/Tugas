<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Projek joj</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
    <body class="p-10">
        <h1 class="text-3xl font-bold">Hello JOj</h1>
        <div class="py-10">
            <a href="{{ route('show.category') }}" class="bg-slate-500 text-white px-2 py-1 rounded-sm">Go category</a>
        </div>
        <div class="w-1/2 flex flex-col gap-5">
        @foreach ($data as $item )
            <div class="shadow">
                <div class="">
                    Name : {{ $item->name }}
                </div>
                <div class="">
                    Address : {{ $item->address }}
                </div>
                <div class="">Hobby :</div>
            <ul class="">
            @foreach ($item->hobby  as $hobby )
                <li class="list-disc">{{ $hobby }}</li>
            @endforeach
        </ul>
    </div>
        @endforeach
        {{ $data->links() }}
</body>
</html>