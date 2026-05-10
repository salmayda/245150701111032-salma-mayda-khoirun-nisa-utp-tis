<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $documentationTitle }}</title>

    <link rel="stylesheet" type="text/css" href="/docs/swagger-ui.css">

    <link rel="icon" type="image/png" href="/docs/favicon-32x32.png" sizes="32x32"/>
    <link rel="icon" type="image/png" href="/docs/favicon-16x16.png" sizes="16x16"/>

    <style>
        html {
            box-sizing: border-box;
            overflow-y: scroll;
        }

        *,
        *:before,
        *:after {
            box-sizing: inherit;
        }

        body {
            margin: 0;
            background: #fafafa;
        }
    </style>
</head>

<body>

<div id="swagger-ui"></div>

<script src="/docs/swagger-ui-bundle.js"></script>
<script src="/docs/swagger-ui-standalone-preset.js"></script>

<script>
window.onload = function () {

    const ui = SwaggerUIBundle({
        url: "/docs/api-docs.json",
        dom_id: '#swagger-ui',

        presets: [
            SwaggerUIBundle.presets.apis,
            SwaggerUIStandalonePreset
        ],

        layout: "StandaloneLayout"
    });

    window.ui = ui;
}
</script>

</body>
</html>