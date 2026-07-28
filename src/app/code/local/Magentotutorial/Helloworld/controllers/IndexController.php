<?php
class Magentotutorial_Helloworld_IndexController extends Mage_Core_Controller_Front_Action
{
    public function indexAction()
    {
        $this->getResponse()->setBody('Hello World');
    }

    public function goodbyeAction()
    {
        $this->getResponse()->setBody('Goodbye World!');
    }

    public function paramsAction()
    {
        $output = '<dl>';
        foreach ($this->getRequest()->getParams() as $key => $value) {
            $output .= '<dt><strong>Param:</strong>' . $key . '</dt>';
            $output .= '<dt><strong>Value: </strong>' . $value . '</dt>';
        }
        $output .= '</dl>';
        $this->getResponse()->setBody($output);
    }
}