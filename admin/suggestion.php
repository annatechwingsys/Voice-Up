<?php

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
 
    $sql="select * from tbl_suggestion ";
					$tbl=getDatas($sql);
    if($tbl==null){
         echo "<div style='position:relative;top:350px;color:blue;left:620px;font-size:25px;'>RESULT NOT FOUND.......</div>";
    }else
    {
    ?><center>
    <br><br>
    <h3>SUGGESTION FROM FACULTY</h3>
    
				<table border="1" style="position:relative;width:900px;left:0px;">
					<thead>
						<tr>
                            <th>FACULTY NAME</th>
                            <th>DEPARTMENT</th>
                            <th>SEMESTER</th>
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
                        $id=$tbl[0][1];
                        $sql="select * from tbl_faculty where faculty_id='$id'";
                        $tb=getDatas($sql);
                        $dep=$tb[0][7];
                        $sem=$tb[0][8];
					?>
					<tbody><tr >
						<td><?php echo $tbl[$i][2];?>
						<td><?php echo $dep;?>
						<td><?php echo $sem;?>
                        <td><?php echo $tbl[$i][3];?>
                             <td><a href="?id=<?php echo $tbl[$i][0];?>" class="aa"><button>DELETE</button></a>
				    
						</td>
						
					<?php 
					}
					?>
					</tbody>
				
				</table>
    </center>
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