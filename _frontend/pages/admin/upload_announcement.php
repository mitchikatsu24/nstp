<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<title>Preskool - Students</title>

<link rel="shortcut icon" href="<?=assets()?>/img/favicon.png">

<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?=assets()?>/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/feather/feather.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/icons/flags/flags.css">

<link rel="stylesheet" href="<?=assets()?>/css/bootstrap-datetimepicker.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/select2/css/select2.min.css">

<link rel="stylesheet" href="<?=assets()?>/css/style.css">
<?php code_library() ?>
</head>
<body>

<div class="main-wrapper">

<?php include_page("topbarm")?>
<?php include_page("admin_sidebar/sidebar")?>




<div class="page-wrapper">
 <div class="container">
  <!-- Upload Section -->
  <div class="status-box">
    <h3>Create Announcement</h3>
    <textarea id="statusInput" placeholder="Write your announcement..."></textarea>
    <button onclick="postStatus()">Post</button>
    <div class="clear"></div>
  </div>

  <!-- Uploaded Posts Section -->
  <div class="feed" id="feed">
    <h3>Posts</h3>
    <!-- Posts will be added here -->
  </div>
</div>

</div>


<script src="<?=assets()?>/js/jquery-3.6.0.min.js"></script>

<script src="<?=assets()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="<?=assets()?>/js/feather.min.js"></script>

<script src="<?=assets()?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

<script src="<?=assets()?>/plugins/select2/js/select2.min.js"></script>

<script src="<?=assets()?>/plugins/moment/moment.min.js"></script>
<script src="<?=assets()?>/js/bootstrap-datetimepicker.min.js"></script>

<script src="<?=assets()?>/js/script.js"></script>
</body>
</html>
<script>
  function postStatus() {
    const input = document.getElementById('statusInput');
    const feed = document.getElementById('feed');

    if (input.value.trim() !== '') {
      const post = document.createElement('div');
      post.className = 'post';

      const content = document.createElement('div');
      content.className = 'content';
      content.textContent = input.value;

      const date = document.createElement('div');
      date.className = 'date';
      const now = new Date();
      date.textContent = now.toLocaleString();

      const actions = document.createElement('div');
      actions.className = 'post-actions';
      const editBtn = document.createElement('span');
      editBtn.innerHTML = '📝';
      editBtn.title = 'Edit';
      editBtn.onclick = () => editPost(content, date);

      const deleteBtn = document.createElement('span');
      deleteBtn.innerHTML = '🗑️';
      deleteBtn.title = 'Delete';
      deleteBtn.onclick = () => post.remove();

      actions.appendChild(editBtn);
      actions.appendChild(deleteBtn);

      post.appendChild(content);
      post.appendChild(date);
      post.appendChild(actions);
      feed.appendChild(post); // Add to bottom
      input.value = '';
    }
  }

  function editPost(contentElement, dateElement) {
    const currentText = contentElement.textContent;
    const newText = prompt("Edit your post:", currentText);
    if (newText !== null && newText.trim() !== '') {
      contentElement.textContent = newText;
      const now = new Date();
      dateElement.textContent = `${now.toLocaleString()} (edited)`;
    }
  }
</script>
<style>
 body {
      font-family: Arial, sans-serif;
      background-color: #e9ebee;
      display: flex;
      justify-content: center;
      padding: 40px 20px;
      margin: 0;
    }

    .container {
      width: 100%;
      max-width: 800px;
      background-color: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .status-box {
      margin-bottom: 20px;
    }

    textarea {
      width: 100%;
      height: 120px;
      padding: 15px;
      font-size: 18px;
      border: 1px solid #ccc;
      border-radius: 8px;
      resize: none;
      box-sizing: border-box;
    }

    button {
      background-color: #1877f2;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 10px;
      float: right;
    }

    .feed {
      margin-top: 30px;
    }

    .post {
      background-color: #f0f2f5;
      padding: 20px;
      border-radius: 8px;
      margin-top: 20px;
      word-wrap: break-word;
      white-space: pre-wrap;
    }

    .date {
      font-size: 13px;
      color: gray;
      margin-top: 10px;
    }

    .clear {
      clear: both;
    }
  </style>