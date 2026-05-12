<?php
include 'config.php';
include 'header.php';

$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<section class="container">

    <h2>All Books</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Book Name</th>
            <th>Author Name</th>
            <th>Category</th>
            <th>Quantity</th>
        </tr>

        <?php
        while($row = mysqli_fetch_assoc($result))
        {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['book_name']; ?></td>
            <td><?php echo $row['author_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

</section>

<?php include 'footer.php'; ?>