<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Cars</title>
        <meta charset="utf-8" />
    </head>

    <body>

        <?php 
        require_once "settings.php";
        
        $query = "SELECT * FROM cars";
        $result = mysqli_query($conn, $query);
        ?>


        <table border="1">
            <tr>
                <th>Car ID</th>
                <th>Make</th>
                <th>Model</th>
                <th>Price</th>
                <th>Year of Manufacture</th>
            </tr>

            <?php
        if ($conn)
            {
                echo "<p> Connections Successful </p>";
                $query = "SELECT * FROM cars";
                $result = mysqli_query($conn, $query);
            }   
                if($result){
                    while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['car_id'] . "</td>";
    echo "<td>" . $row['make'] . "</td>";
    echo "<td>" . $row['model'] . "</td>";
    echo "<td>" . $row['price'] . "</td>";
    echo "<td>" . $row['yom'] . "</td>";
    echo "</tr>";
                    }
                
            }   else {
                    echo "<tr><td colspan='5'>There are no cars to display.</td></tr>";

                }

                mysqli_close($conn);

            ?>
    </body>
</html>
