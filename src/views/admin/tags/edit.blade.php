<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>SiteSeo - Edit Tag</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans min-h-screen bg-gray-50 text-gray-900 antialiased">
    <div class="max-w-2xl mx-auto px-6 py-10">
        <div class="mb-6">
            <a href="{{ route('siteseo.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to Tags</a>
            <h1 class="text-2xl font-bold tracking-tight mt-2">
                Edit Tag
                <span class="font-mono text-lg text-gray-400">{{ $tag->page }}</span>
            </h1>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
            <form action="{{ route('siteseo.update', $tag) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @method('PUT')
                @include('siteseo::admin.tags.partial.form')
            </form>
        </div>
    </div>
</body>
</html>
