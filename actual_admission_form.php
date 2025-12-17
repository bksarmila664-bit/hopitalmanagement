<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>datas</title>
	<style>
		table{
			width: 100%;
			text-align: center;
		}
		.search-container {
			margin: 20px 0;
		}
	</style>
</head>
<body>

<?php
	include 'adminconnection.php';
?>

<section class="max-w-[1800px] mx-auto">

	<!-- Search Box -->
	<form method="GET" class="search-container">
		<input type="text" name="search" placeholder="Search by name, email, or course..." style="padding: 10px; width: 300px;">
		<button type="submit" style="padding: 10px;">Search</button>
	</form>

	<table border="1" cellspacing="0px">
	<thead>
		<tr>
			<td>sn</td>
			<td>name</td>
			<td>email</td>
		<td>dob</td>
			<td>address</td>
			<td>gpa</td>
			<td>phone number</td>
			<td>parent name</td>
			<td>selected course</td>
		
			<td>marksheet</td>
			<td>transfer</td>
			<td>delete</td>
		</tr>
	</thead>
	<tbody>
	<?php 

	// Search functionality
	$search = isset($_GET['search']) ? $_GET['search'] : '';

	// SQL query to search based on name, email, or selected course
	$select = "SELECT * FROM admissionform WHERE sname LIKE '%$search%' OR email LIKE '%$search%' OR course LIKE '%$search%'";
	$query = mysqli_query($conn, $select);
	$rows = mysqli_num_rows($query);

	if ($rows > 0) {
		while ($fetch = mysqli_fetch_array($query)) {
	?>
	<tr>
		<td><?php echo $fetch['aid']; ?></td>
		<td><?php echo $fetch['sname']; ?></td>
		<td><?php echo $fetch['email']; ?></td>
		<td><?php echo $fetch['dob']; ?></td>

		<td>
			<span>temprary address:</span><?php echo $fetch['taddress']; ?><br>
			<span>permanent address:</span><?php echo $fetch['paddress']; ?><br>
		</td>
		<td><?php echo $fetch['gpa']; ?></td>
		<td><?php echo $fetch['phonenumber']; ?></td>
		<td>
			<span>father name:</span><?php echo $fetch['fname']; ?><br>
			<span>mother name:</span><?php echo $fetch['mname']; ?><br>
		</td>
		<td><?php echo $fetch['course']; ?></td>
		
		<td><img src="../student/<?php echo $fetch['marksheet']; ?>" height="100px"></td>
		<td><img src="../student/<?php echo $fetch['transfer'];?>" height="100px"></td>
		<td><a href="deleteadmissionform.php?dadmission=<?php echo $fetch['aid']; ?>">delete</a></td>
	</tr>
	<?php
		}
	} else {
	?>
	<tr>
		<td colspan="11" style="text-align:center;">No data found</td>
	</tr>
	<?php
	}
	?>
	</tbody>
	</table>
</section>

</body>
</html>
