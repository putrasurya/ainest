<!DOCTYPE html>
<html lang="en">
<head>
    @if (isset($head))
        {{ $head }}
    @endif
</head>
<body>
    {{ $slot }}
</body>
</html>