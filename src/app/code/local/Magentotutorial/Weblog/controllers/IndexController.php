<?php
class Magentotutorial_Weblog_IndexController extends Mage_Core_Controller_Front_Action
{
    public function indexAction()
    {
        $this->loadLayout();
        $this->renderLayout();
    }

    public function testModelAction()
    {
        try {
            $params = $this->getRequest()->getParams();
            $blogpost = Mage::getModel('weblog/blogpost');
            $output = "Loading the blogpost with an ID of " . $params['id'] . "<br/>";
            $blogpost->load($params['id']);
            $data = $blogpost->getData();
            $output .= '<pre>' . print_r($data, true) . '</pre>';
        } catch (Exception $e) {
            $output = 'ERRO: ' . $e->getMessage() . '<pre>' . $e->getTraceAsString() . '</pre>';
        }
        $this->getResponse()->setBody($output);
    }

    public function createNewPostAction()
    {
        $blogpost = Mage::getModel('weblog/blogpost');
        $blogpost->setTitle('Code Post!');
        $blogpost->setPost('This post was created from code!');
        $blogpost->save();
        $this->getResponse()->setBody('post with ID ' . $blogpost->getId() . ' created');
    }

    public function editFirstPostAction()
    {
        $blogpost = Mage::getModel('weblog/blogpost');
        $blogpost->load(1);
        $blogpost->setTitle("The First post!");
        $blogpost->save();
        $this->getResponse()->setBody('post edited');
    }

    public function deleteFirstPostAction()
    {
        $blogpost = Mage::getModel('weblog/blogpost');
        $blogpost->load(1);
        $blogpost->delete();
        $this->getResponse()->setBody('post removed');
    }

    public function showAllBlogPostsAction()
    {
        $posts = Mage::getModel('weblog/blogpost')->getCollection();
        $output = '';
        foreach ($posts as $blogpost) {
            $output .= '<h3>' . $blogpost->getTitle() . '</h3>';
            $output .= nl2br($blogpost->getPost());
    }
        $this->getResponse()->setBody($output);
    }

}