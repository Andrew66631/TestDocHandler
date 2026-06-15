<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Uploads</title>
</head>
<body>

<h1>Uploads</h1>

<table border="1" id="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>File</th>
        <th>Status</th>
        <th>Accepted</th>
        <th>Rejected</th>
    </tr>
    </thead>

    <tbody></tbody>
</table>

<script>

    async function loadUploads() {

        const response = await fetch(
            '/api/documents',
            {
                headers: {
                    'X-API-Key': 'secret-api-key'
                }
            }
        );

        const result = await response.json();

        const tbody =
            document.querySelector('tbody');

        result.data.forEach(item => {

            tbody.innerHTML += `
            <tr>
                <td>${item.id}</td>
                <td>${item.file_name}</td>
                <td>${item.status}</td>
                <td>${item.accepted_rows}</td>
                <td>${item.rejected_rows}</td>
            </tr>
        `;
        });
    }

    loadUploads();

</script>

</body>
</html>