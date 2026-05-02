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
    color: orange;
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
        background-color:red;
        color: black;
    }
    body{
        background:url(abcd.jpg) no-repeat top fixed ;
        background-size:cover;
        height: 1000px;
        
    }
    </style>
 </head>
<body>
	<!--user--->
	
<?php
    
    $sql="select * from tbl_category";
					$tbl=getDatas($sql);
    if($tbl==null){
         echo "<div style='position:relative;top:350px;color:blue;left:620px;font-size:25px;'>NO CATEGORY ADDED.......</div>";
    }else
    {
    ?>
    
				<table border="1" style="position:relative;width:900px;left:330px;top:160px;">
					<thead>
						<tr>
                            <th>CATEGORY NAME</th>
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
						<td><?php echo $tbl[$i][1];?>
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
    $sql="delete from tbl_category where cid='$d'";
    setDatas($sql);
    nextpage("view_category.php");
}

?>