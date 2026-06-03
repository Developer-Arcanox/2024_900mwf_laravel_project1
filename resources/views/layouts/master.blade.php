<!DOCTYPE html>
<html>
<head>
    <title>@yield("title")</title>

    @yield("css")

</head>
<body>

@include("components.header")

@yield("content")

</body>
</html>