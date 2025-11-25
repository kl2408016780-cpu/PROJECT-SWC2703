<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bloome Reports</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5efeb;
      color: #333;
      margin: 0;
    }

    .container {
      width: 85%;
      margin: 40px auto;
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      background-color: #d7efe6;
      color: #5b7760;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 25px;
    }

    /* FILTER BAR */
    .filter-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 20px;
      background: #f4e8e8;
      padding: 15px;
      border-radius: 10px;
    }

    .filter-bar input,
    .filter-bar select {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #dcdcdc;
      font-size: 14px;
      width: 100%;
    }

    .filter-bar .btn {
      background-color: #63922E;
      padding: 10px 15px;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      white-space: nowrap;
    }

    .filter-bar .btn:hover {
      background-color: #6c9d8e;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #ffe0e0;
      text-align: left;
    }

    tr:hover {
      background-color: #fafafa;
    }

    .back-btn {
      display: block;
      width: fit-content;
      margin: 25px auto 0;
      padding: 10px 18px;
      background-color: #88b8a9;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 500;
    }
  </style>
</head>

<body>

<div class="container">

  <h2>Admin Report Records</h2>

  <!-- FILTER BAR FORM -->
  <form method="GET">
    <div class="filter-bar">

      <input type="text" name="search" placeholder="Search reports..."
        value="<?= $_GET['search'] ?? '' ?>">

      <select name="sort">
        <option value="">Sort by</option>
        <option value="newest" <?= (($_GET['sort'] ?? '')=='newest')?'selected':'' ?>>Newest → Oldest</option>
        <option value="oldest" <?= (($_GET['sort'] ?? '')=='oldest')?'selected':'' ?>>Oldest → Newest</option>
      </select>

      <input type="date" name="from" value="<?= $_GET['from'] ?? '' ?>">
      <input type="date" name="to" value="<?= $_GET['to'] ?? '' ?>">

      <button class="btn" type="submit">Apply</button>

      <a class="btn" href="view_reports.php" style="background:#e38b8b;">Reset</a>
    </div>
  </form>

  <?php
  $conn = new mysqli('localhost', 'root', '', 'bloome');
  if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

  // BASE QUERY
  $sql = "SELECT * FROM reports WHERE 1=1";

  // SEARCH
  if (!empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql .= " AND (title LIKE '%$search%' OR content LIKE '%$search%')";
  }

  // DATE FILTER
  if (!empty($_GET['from'])) {
    $from = $_GET['from'];
    $sql .= " AND DATE(created_at) >= '$from'";
  }
  if (!empty($_GET['to'])) {
    $to = $_GET['to'];
    $sql .= " AND DATE(created_at) <= '$to'";
  }

  // SORT
  if (!empty($_GET['sort'])) {
    if ($_GET['sort'] == "newest") {
      $sql .= " ORDER BY created_at DESC";
    } else if ($_GET['sort'] == "oldest") {
      $sql .= " ORDER BY created_at ASC";
    }
  } else {
    $sql .= " ORDER BY created_at DESC";
  }

  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Content</th>
              <th>Created At</th>
            </tr>";

    while($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['title']}</td>
              <td>{$row['content']}</td>
              <td>{$row['created_at']}</td>
            </tr>";
    }

    echo "</table>";

  } else {
    echo "<p style='text-align:center; padding:20px;'>No reports found.</p>";
  }

  $conn->close();
  ?>

  <a href="admin_dashboard.html" class="back-btn"> Back to Dashboard</a>

</div>

</body>
</html>
