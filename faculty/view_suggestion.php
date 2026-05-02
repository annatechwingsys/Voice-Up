<?php
session_start();
$user=$_SESSION['userid'];
//include_once("../shares/db/mydatabase.inc");
include_once("top.php");
  ?>
 <head>
<style>
 table{
                   border: 2px solid #111;
                   border-radius: 1em;
                   width: 80%;
                   margin-left:0px;
                   
               }
               th {
    background: rgba(0, 0, 0, 0.7); /* Black background with 0.5 opacity */
    color: white;
    height: 40px;
                   text-align: center;
}
     td{
        background: rgba(0, 0, 0, 0.7); /* Black background with 0.5 opacity */
        color:whitesmoke;
         text-align: center;
        }
    
tr{
    height: 30px;
    border-bottom: 1px solid #ddd;
}
    .img-responsive{
                height:40px;
                width: 40px;
    }
    .aa:link, .aa:visited {
  background-color: #ccc;
  color: red;
  padding: 10px 14px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
}
    
  td:hover{
        background-color:black;
        color: whitesmoke;
    }
  body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: url('../temp/img/bgvox2.png') no-repeat center center/cover;
            color: #0f172a;
        }
    </style>
 </head>
<body>
	<!--user--->
	
<?php
    $sql="select * from tbl_faculty where email='$user'";
$tbl=getDatas($sql);
    $fid=$tbl[0][0];
    $sql="select * from tbl_suggestion where staff_id='$fid'";
					$tbl=getDatas($sql);
    if($tbl==null){
         echo "<div style='position:relative;top:350px;color:blue;left:620px;font-size:25px;'>RESULT NOT FOUND.......</div>";
    }else
    {
    ?>
    
				<table border="1" style="position:relative;width:900px;left:330px;top:160px;">
					<thead>
						<tr>
                            <th>FACULTY NAME</th>
                            <th>SUGGESTION</th>
                            <th>DELETE</th>
                         
				       </tr>
					</thead>
					<?php
					
					for($i=0;$i<count($tbl);$i++)
					{
						for($j=0;$j<count($tbl[$i]);$j++)
						{
						}
					?>
					<tbody><tr >
						<td><?php echo $tbl[$i][2];?>
                        <td><?php echo $tbl[$i][3];?>
                             <td><a href="?id=<?php echo $tbl[$i][0];?>" class="aa"><button>DELETE</button></a>
				    
						</td>
						
					<?php 
					}
					?>
					</tbody>
				
				</table>
    <?php
    }
    ?>
</body>
	<!--user-->
<?php
if(isset($_GET['id'])){
    
    $d=$_GET['id'];
    $sql="delete from tbl_suggestion where sug_id='$d'";
    setDatas($sql);
    nextpage("view_suggestion.php");
}

?>