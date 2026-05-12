<?php
include 'config.php';

$message = "";

if(isset($_POST['submit']))
{
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    // Validation
    if(empty($book_name) || empty($author_name) || empty($category) || empty($quantity))
    {
        $message = "All fields are required!";
    }
    else
    {
        $sql = "INSERT INTO books(book_name, author_name, category, quantity)
                VALUES('$book_name', '$author_name', '$category', '$quantity')";

        if(mysqli_query($conn, $sql))
        {
            $message = "Book Added Successfully!";
        }
        else
        {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<?php include 'header.php'; ?>

<section class="container">

    <h2>Add New Book</h2>

    <p class="message"><?php echo $message; ?></p>

    <form method="POST">

        <input type="text" name="book_name" placeholder="Enter Book Name">

        <input type="text" name="author_name" placeholder="Enter Author Name">

        <input type="text" name="category" placeholder="Enter Category">

        <input type="number" name="quantity" placeholder="Enter Quantity">

        <button type="submit" name="submit">Add Book</button>

    </form>

</section>

<?php include 'footer.php'; ?>