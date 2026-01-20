<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
</head>
<body>

<h2>Student List</h2>

<table border="1" id="studentTable">
    <tr>
        <th>First Name</th>
        <th>Last Name</th>
    </tr>
</table>

<script>
fetch("../backend/get_studdent.php")
    .then(response => response.json())
    .then(data => {
        const table = document.getElementById("studentTable");

        data.forEach(student => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${student.fname}</td>
                <td>${student.lname}</td>
            `;
            table.appendChild(row);
        });
    });
</script>

</body>
</html>
