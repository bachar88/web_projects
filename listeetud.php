<?php
require_once 'nav.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="tp.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"><style>
        img{
            height: 30px;
            width: 30px;
        }
    </style>
</head>
<body>
    <?php
   echo display_nav();
    ?>
    <div class="container">

<h3>Liste des étudiants</h3>

<div class="top-bar">

<input type="text" placeholder="Veuillez renseigner votre filtre">
<button class="filter-btn">Filtrer</button>

<a href="add_student.php"><img src="add.webp" alt="Add Student" class="add-icon"></a>

<div class="search-box">
Search: <input type="text">
</div>

</div>

<div class="export-buttons">
<button>Copy</button>
<button>Excel</button>
<button>CSV</button>
<button>PDF</button>
</div>

<table>

<thead>
<tr>
<th>id</th>
<th>image</th>
<th>name</th>
<th>birthday</th>
<th>section</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<tr>
<td>1</td>
<td><img src="https://i.pravatar.cc/40"></td>
<td>Aymen</td>
<td>1982-02-07</td>
<td>GI</td>

<td class="actions">
<i class="bi bi-info-circle text-primary"></i>
<i class="bi bi-pencil text-warning"></i>
<i class="bi bi-trash text-danger"></i>
<a href="view_student.php?id=1"><i class="bi bi-info-circle text-primary"></i></a>
<a href="edit_student.php?id=1"><i class="bi bi-pencil text-warning"></i></a>
<a href="delete_student.php?id=1"><i class="bi bi-trash text-danger"></i></a>
</td>

</tr>

<tr>
<td>2</td>
<td><img src="https://i.pravatar.cc/40"></td>
<td>Skander</td>
<td>2018-07-11</td>
<td>GI</td>

<td class="actions">
<i class="bi bi-info-circle text-primary"></i>
<i class="bi bi-pencil text-warning"></i>
<i class="bi bi-trash text-danger"></i>
</td>

</tr>

</tbody>

</table>

<div class="footer">

<p>Showing 1 to 2 of 2 entries</p>

<div class="pagination">
<button>Previous</button>
<button class="active">1</button>
<button>Next</button>
</div>

</div>

</div>
</body>
</html>


