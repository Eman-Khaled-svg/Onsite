<?php
include '../inc/data.php';
include '../inc/header.php';
include '../components/nav.php';

// Get book ID from URL
$selected = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Find the book with matching ID
    foreach ($details as $book) {
        if ($book['id'] == $id) {
            $selected = $book;
            break;
        }
    }
}

// If no book found, show error
if (!$selected) {
    echo "<div class='container text-center text-white py-5'>";
    echo "<h2>الكتاب غير موجود</h2>";
    echo "<a href='../index.php' class='btn btn-primary mt-3'>العودة للصفحة الرئيسية</a>";
    echo "</div>";
    include '../inc/footer.php';
    exit;
}
?>

<body class="bg-dark">
   <header class="py-3 bg-dark text-white">
    <div class="container text-center">
      <h1 class="display-4 fw-bold  text-primary">
         <?php echo $selected['title']; ?></h1>
    </div>
  </header>

  <div class="container">
    <div class="cards d-flex gap-5 py-5 justify-content-evenly m-2 text-center flex-wrap">
      <div class="img">
        <img src="../img/<?php echo $selected['img']; ?>" alt="<?php echo $selected['title']; ?>" style="max-width:350px; border-radius:10px;">
      </div>
      <div class="details text-start text-white">

        <p class="fs-5"><strong>Author:</strong> <?php echo $selected['author']; ?></p>
        <p class="fs-5"><strong>Genre:</strong> <?php echo $selected['genre']; ?></p>
        <p class="fs-5"><strong>Published:</strong> <?php echo $selected['published']; ?></p>
        <p class="fs-5"><strong>Description:</strong> <?php echo $selected['desce']; ?></p>
        <a href="../index.php" class="btn btn-primary mt-3">Back to Home</a>
        <a href="../index.php" class="btn btn-outline-primary mt-3 ml-4 gap-5 ">Buy</a>
        
      </div>
    </div>
  </div>

<?php
include '../inc/footer.php';
?>
</body>