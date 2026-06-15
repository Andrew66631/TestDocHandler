<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Загрузка документа</title>
</head>
<body>

<h1>Загрузить файл</h1>

<form
        id="upload-form"
        enctype="multipart/form-data"
>
    <input
            type="file"
            name="file"
            accept=".xlsx"
            required
    >

    <button type="submit">
        загрузить
    </button>
</form>

<pre id="result"></pre>

<script>

    document
        .getElementById('upload-form')
        .addEventListener('submit', async function (e) {

            e.preventDefault();

            const formData = new FormData(this);

            const response = await fetch(
                '/api/documents/upload',
                {
                    method: 'POST',
                    headers: {
                        'X-API-Key': 'secret-api-key'
                    },
                    body: formData
                }
            );

            const data = await response.json();

            document
                .getElementById('result')
                .textContent =
                JSON.stringify(data, null, 4);
        });

</script>

</body>
</html>