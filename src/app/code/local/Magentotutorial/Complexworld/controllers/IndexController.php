<?php
class Magentotutorial_Complexworld_IndexController extends Mage_Core_Controller_Front_Action
{
    public function indexAction()
    {
        try {
            $weblog2 = Mage::getModel('complexworld/eavblogpost');
            $weblog2->load(1);
            $output = '<pre>' . print_r($weblog2->getData(), true) . '</pre>';
        } catch (Exception $e) {
            $output = 'ERRO: ' . $e->getMessage();
        }
        $this->getResponse()->setBody($output);
    }

    public function populateEntriesAction()
    {
        try {
            for ($i = 0; $i < 10; $i++) {
                $weblog2 = Mage::getModel('complexworld/eavblogpost');
                $weblog2->setTitle('This is a test ' . $i);
                $weblog2->setContent('This is test content ' . $i);
                $weblog2->setDate(now());
                $weblog2->save();
            }
            $output = 'Done';
        } catch (Exception $e) {
            $output = 'ERRO: ' . $e->getMessage();
        }
        $this->getResponse()->setBody($output);
    }

    public function showCollectionAction()
    {
        try {
            $weblog2 = Mage::getModel('complexworld/eavblogpost');
            $entries = $weblog2->getCollection()
                ->addAttributeToSelect('title')
                ->addAttributeToSelect('content');
            $entries->load();

            $output = '';
            foreach ($entries as $entry) {
                $output .= '<h2>' . $entry->getTitle() . '</h2>';
                $output .= '<p>Date: ' . $entry->getDate() . '</p>';
                $output .= '<p>' . $entry->getContent() . '</p>';
            }
            $output .= '<br>Done<br>';
        } catch (Exception $e) {
            $output = 'ERRO: ' . $e->getMessage();
        }
        $this->getResponse()->setBody($output);
    }
}