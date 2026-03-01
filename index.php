<?php
session_start();
if (!isset($_SESSION["user"])) {
    http_response_code(403);
    exit("Доступ запрещён");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Менеджер задач</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#0f172a;
    color:white;
}
.container{
    width:700px;
    margin:50px auto;
    background:#1e293b;
    padding:30px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.4);
}
input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:none;
    margin-top:10px;
}
button{
    padding:10px 15px;
    border:none;
    border-radius:10px;
    background:#3b82f6;
    color:white;
    cursor:pointer;
    margin-top:10px;
}
button:hover{
    background:#2563eb;
}
.task{
    background:#334155;
    padding:12px;
    border-radius:12px;
    margin-top:10px;
    display:flex;
    justify-content:space-between;
}
.delete{
    background:#ef4444;
}
.delete:hover{
    background:#dc2626;
}
.logout{
    display:inline-block;
    margin-top:20px;
    color:#f87171;
}
</style>
</head>
<body>

<div class="container">

<h2>Здравствуйте, <?= htmlspecialchars($_SESSION["user"]) ?> 👋</h2>

<input type="text" id="taskText" placeholder="Введите задачу">
<button onclick="addTask()">Добавить</button>

<div id="tasks"></div>

<a class="logout" href="logout.php">Выход</a>

</div>

<script>
function loadTasks(){
    fetch("api.php")
    .then(res=>res.json())
    .then(data=>renderTasks(data.tasks));
}

function addTask(){
    let text=document.getElementById("taskText").value.trim();
    if(text==="") return;

    fetch("api.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({action:"add",text:text})
    })
    .then(res=>res.json())
    .then(data=>{
        renderTasks(data.tasks);
        document.getElementById("taskText").value="";
    });
}

function deleteTask(id){
    fetch("api.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({action:"delete",id:id})
    })
    .then(res=>res.json())
    .then(data=>renderTasks(data.tasks));
}

function renderTasks(tasks){
    let container=document.getElementById("tasks");
    container.innerHTML="";
    tasks.forEach(task=>{
        container.innerHTML+=`
        <div class="task">
            <span>${task.text}</span>
            <button class="delete" onclick="deleteTask('${task.id}')">Удалить</button>
        </div>`;
    });
}

loadTasks();
</script>

</body>
</html>