<?php

class Post extends MysqliConnect{
    private $title , $videoLink , $description , $image , $category , $type , $id;
    
    public function setPostValue($title , $videoLink , $description , $image , $category , $type , $id = null){
        $this->title        = trim($this->html($this->esc($title)));
        $this->videoLink    = trim($this->html($this->esc($videoLink)));
        $this->description  = $this->esc($description);
        $this->image        = $image;
        $this->category     = (int)$category;
        $this->type         = $type;
        $this->id           = (int)$id;
    }
    
    private function checkPostInput(){
        if(empty($this->title)){
            Messages::setMsg('خطأ', "الرجاء ادخال عنوان الموضوع", 'danger');
            echo Messages::getMsg();
        }else if(empty ($this->videoLink)){
            Messages::setMsg('خطأ', "الرجاء ادخال رابط اليوتيوب", 'danger');
            echo Messages::getMsg();
        }elseif(!preg_match("/^https:\/\/(?:www\.)?(?:youtube.com)\/(?:watch\?(?=.*v=([\w\-]+))(?:\S+)?|([\w\-]+))$/", $this->videoLink)){
            Messages::setMsg('خطأ', "الرجاء ادخال رابط يوتيوب صحيح", 'danger');
            echo Messages::getMsg();
        }else if(empty ($this->description)){
            Messages::setMsg('خطأ', "الرجاء ادخال الوصف البسيط للفيديو", 'danger');
            echo Messages::getMsg();
        }else if($this->image === null and $this->type == "add"){
            Messages::setMsg('خطأ', "الرجاء اختيار الصورة", 'danger');
            echo Messages::getMsg();
        }else if(empty ($this->category)){
            Messages::setMsg('خطأ', "الرجاء اختيار القسم", 'danger');
            echo Messages::getMsg();
        }else{
            if($this->type == 'add'){
                $image = new Image($this->image);
                if($image->Image()){
                    $this->image = $image->uploadImage;
                    return TRUE;
                }
            }else if($this->type != 'add' and $this->image !== NULL){
                $image = new Image($this->image);
                if($image->Image()){
                    $this->image = $image->uploadImage;
                    return TRUE;
                }
            }else{
                return TRUE;
            }
            return FALSE;
        }
    }
    
    public function DisplayError(){
        if($this->checkPostInput()){
            $this->checkType();
        }
    }
    
    private function checkType(){
        if($this->type == "add"){
            $this->addNewPost();
        }else{
            $this->editPost();
        }
    }
    
    private function addNewPost(){
        $link = base_convert(microtime(FALSE), 10, 36);
        $this->insert("post", "`title`, `video`, `desc`, `image`, `category` ,`link`",
                    "'$this->title','$this->videoLink','$this->description','$this->image','$this->category' , '$link'"
                );
        if($this->execute()){
            echo Messages::setMsg('تم', 'اضافة الفيديو الجديد بنجاح', 'success') . Messages::getMsg();
        }
        return FALSE;
    }
    
    private function editPost(){
        if($this->image == NULL){
            $this->update('post', "`title`='$this->title',`video`='$this->videoLink',`desc`='$this->description',`category`='$this->category'", 'id', $this->id);
            if($this->execute()){
                echo Messages::setMsg('تم', 'تحديث الفيديو بنجاح', 'success') . Messages::getMsg();
            }
        }else{
            $this->update('post', "`title`='$this->title',`video`='$this->videoLink',`image`='$this->image',`desc`='$this->description',`category`='$this->category'", 'id', $this->id);
            if($this->execute()){
                echo Messages::setMsg('تم', 'تحديث الفيديو بنجاح', 'success') . Messages::getMsg();
            }
        }
    }
    
    public function displayPost($other = null){
        $this->query('*', 'post' , $other);
        $this->execute();
        if($this->rowCount() > 0){
            while ($rows = $this->fetch()){
                $post[] = $rows;
            }
            return $post;
        }else{
            return NULL;
        }
    }
    
    public function deletePost($id){
        $this->query('id, image', 'post', "WHERE `id` = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            $img = $this->fetch();
            $image_path = __DIR__ . '/../libs/uplaod/' . $img['image'];
            if(file_exists($image_path)){
                unlink($image_path);
            }
            $this->delete('post', 'id', $id);
            if($this->execute()){
                echo Messages::setMsg('تم', 'حذف الفيديو بنجاح', 'success') . Messages::getMsg();
            }
        }else{
            header("Location: tubes.php");
        }
    }
    
    public function checkPostUrl($id){
        $id = $this->esc($this->html($id));
        $this->query('id', 'post', "WHERE `link` = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            $id = $this->fetch();
            return $id['id'];
        }else{
            header("Location: index.php");
        }
    }
    
    public function LikePost($title , $cat , $id){
        $this->query('id,title , link , image', 'post', "WHERE `title` LIKE '%$title%' AND `id` != '$id' ORDER BY RAND() LIMIT 6");
        if($this->execute() and $this->rowCount() > 0){
            while ($posts = $this->fetch()){
                $post[] = $posts;
            }
            return $post;
        }else{
            $this->query('title , link , image', 'post', "WHERE `category` = '$cat' ORDER BY RAND() LIMIT 6");
            if($this->execute() and $this->rowCount() > 0){
                while ($posts = $this->fetch()){
                    $post[] = $posts;
                }
            return $post;
            }
        }
    }
    
    public function updatePostView($id){
        $this->query('view', 'post', "WHERE `id` = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            $view = $this->fetch();
            $newView = $view['view']+1;
            $this->update('post', "`view` = '$newView'", 'id', $id);
            $this->execute();
        }
    }
    
    public function addNewComment($id , $comment , $dir){
        $id = (int)$id;
        $comment = $this->esc($this->html($comment));
        $user = $_SESSION['user']['id'];
        $this->insert('reply', '`user_id`, `post_id`, `comment`', "'$user','$id','$comment'");
        if($this->execute()){
            header("Location: video.php?v=$dir");
        }
    }
    
    public function getPostreply($id){
        $id = (int)$id;
        $this->query("comment , id , user_id", 'reply', "WHERE `post_id` = '$id' ORDER BY `id` DESC");
        if($this->execute() and $this->rowCount() > 0){
            while ($comments = $this->fetch()){
                $comment[] = $comments;
            }
            return $comment;
        }else{
            return NULL;
        }
    }
    
    public function getUserNameById($id){
        $this->query('farstname , lastname', 'users', "WHERE `id` = '$id'");
        if($this->execute() and $this->rowCount() > 0){
            $user = $this->fetch();
            return $user['farstname'] . ' ' . $user['lastname'];
        }
        return NULL;
    }
    
    public function deletePostReply($id){
        $this->delete('reply', 'id', $id);
        if($this->execute()){
            return TRUE;
        }
        return FALSE;
    }
    
    public function viewCount($id){
        $this->query('view', "post" , "WHERE `id` = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            $view = $this->fetch();
            return $view['view'];
        }else{
            return 0;
        }
    }

    public function displayreply($other = null){
        $this->query('*', 'reply' , $other);
        $this->execute();
        if($this->rowCount() > 0){
            while ($rows = $this->fetch()){
                $post[] = $rows;
            }
            return $post;
        }else{
            return NULL;
        }
    }
    
    public function replyCount($id){
        $this->query('id', "reply" , "WHERE `post_id` = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            return $this->rowCount();
        }else{
            return 0;
        }
    }
    
    public function replysCount(){
        $this->query('id', "reply");
        if($this->execute() and $this->rowCount() > 0){
            return $this->rowCount();
        }else{
            return 0;
        }
    }

    public function postsCount(){
        $this->query('id', "post");
        if($this->execute() and $this->rowCount() > 0){
            return $this->rowCount();
        }else{
            return 0;
        }
    }

    public function getpostLink($id) {
        $this->query('link', "post", "WHERE id = '{$id}'");
        if($this->execute() and $this->rowCount() > 0){
            $link = $this->fetch();
            return $link;
        }else{
            return null;
        }
    }
}
