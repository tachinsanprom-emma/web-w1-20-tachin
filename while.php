<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณแม่สูตรคูณ (While Loop)</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 30px;
            background-color: #fffaf5; 
            color: #333;
        }
  
        a {
            color: #ff6600;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        
        input[type="submit"] {
            background-color: #ff8c1a;
            color: white;
            border: none;
            padding: 4px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        input[type="submit"]:hover {
            background-color: #e67300;
        }
     
        input[type="number"] {
            padding: 3px;
            border: 1px solid #ffb380;
            border-radius: 4px;
        }
       
        table {
            border-collapse: collapse;
            width: 250px;
            margin-top: 15px;
            text-align: center;
            background-color: #ffffff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        }
        th, td {
            border: 1px solid #ffb380; 
            padding: 8px;
        }
        th {
            background-color: #ffe6d5;
            color: #d45500; 
        }
        
        tr:nth-child(even) {
            background-color: #fff5ed;
        }
    </style>
</head>
<body>
    <?php
        
        echo "<h1 style='color:#e65c00'> โปรแกรมคำนวณหน้าที่ 2 </h1>";
    ?>

    <a href="index.php">ไปหน้าที่ 1</a>
    <br><br>

    <h2>โปรแกรมคำนวณแม่สูตรคูณ</h2>

    <form action="" method="GET">
        <label for="num">กรอกแม่สูตรคูณ : </label>
        <input type="number" name="num" id="num" required>
        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET["num"]) && $_GET["num"] != ""){
            $num = $_GET["num"];

            echo "<h3 style='color: #d45500;'>แม่สูตรคูณแม่ " . htmlspecialchars($num) . "</h3>";

         
            echo "<table>";
            echo "<tr>";
            echo "<th>สูตร</th>";
            echo "<th>ผลลัพธ์</th>";
            echo "</tr>";

            
            $i = 1; 
            while($i <= 12){ 
                $result = $num * $i;
                
                echo "<tr>";
                echo "<td>" . $num . " × " . $i . "</td>";
                echo "<td>" . $result . "</td>";
                echo "</tr>";
                
                $i++; 
            }
        
            
            echo "</table>";
        }
    ?>
</body>
</html>