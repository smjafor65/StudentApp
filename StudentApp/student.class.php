<?php
include "db_config.php";
// public 
// private 
// protected

class Student{

public $id;
public $name;
public $result;

public function __construct($_id, $_name, $_result)
{
    $this->id =$_id;
    $this->name =$_name;
    $this->result =$_result;
 
}
public function save(){
    global $db;
    $save=$db->query("insert into students (name,result) 
    values('$this->name','$this->result')");
    if($save){
        return "Data saved successfully";
    }
}

public static function showStudent(){
    global $db;
    $data= $db->query("select * from students");

//  print_r($data);
 $html= "<table>";
 $html.= "<tr><th>ID</th><th>Name</th> <th>Result</th> <th>Action</th></tr>";
 while($row = $data->fetch_object()){
    // print_r($row);
         $html.= "<tr><td>{$row->id}</td><td>{$row->name}</td> <td>{$row->result}</td> <td>  <button> <a href='studentApp.php?EditId={$row->id}'>Edit</a></button>  <button> <a href='studentApp.php?id={$row->id}'>Delete</a></button> </td></tr>";

 }
 $html.= "</table>";
 return  $html;
}


public static function delete($_id){
     global $db;
     $delete= $db->query("delete from students where id=$_id");
     if($delete)
        return true;
  }

 public function update(){
   global $db;
   $update=$db->query("update students set
   name='$this->name',result='$this->result' where id= $this->id");
   if ($update) {
    return true;
   }
  }

 public static function find($_id){
    global $db;
    $data=$db->query("select * from students where id=$_id");

    $student= $data->fetch_assoc();
    if (count($student)) {
        return $student;
    }
        return "No data found";
  }

  public function __toString()
  {
    return "$this->id | $this->name| $this->result";
  }


}



// $student= new Student(5,"Rashed", "Gaibandha");
// $student->save();
// $student->update();
// echo $student;
// Student::delete(1);

// print_r(Student::search(5));
// echo Student::showStudent();
?>


