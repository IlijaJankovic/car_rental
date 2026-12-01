<?php

namespace App\Controllers;

use App\Models\CommentModel;

class CommentController extends AbstractController
{
    public function getAll()
    {
        $properties = [];


        $model = new CommentModel($this->db);
        $comments = $model->getALL();
        $properties += ['comments' => $comments];
        return $this->render('comments.twig', $properties);
    }
    public function leaveComment()
    {
        $properties = [];


        if (!$this->request->isPost()) {
            return $this->render('leaveComment.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('comment')) {
            $properties += ['errorMessage' => 'Enter your comment.'];
            $this->log->warning("Customer (" . $this->userId . ") : No comment entered while leaving a comment");
            return $this->render('leaveComment.twig', $properties);
        }
        $comment = $params->getString('comment');
        $model = new CommentModel($this->db);
        $model->makeComment($this->userId, $comment);

        $this->log->info("Customer (" . $this->userId . ") :Comment successfully created");
        header("Location: /comments");
    }

    public function deleteComents()
    {
        $properties = [];


        $model = new CommentModel($this->db);
        if ($this->request->isPost()) {
            $params = $this->request->getParams();
            $commentId = $params->getString('commentId');
            $this->log->info("Employee (" . $this->userId . ") : Comment successfully deleted");
            $model->delete($commentId);
        }

        $comments = $model->getALL();
        $properties += ['comments' => $comments];
        return $this->render('deleteComments.twig', $properties);
    }
}
