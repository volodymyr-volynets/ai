<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\AI\SDK\Controller\RAG;

use Object\Controller\Permission;
use Object\Form\Wrapper\Import;

class Definitions extends Permission
{
    public function actionIndex()
    {
        $form = new \Numbers\AI\SDK\Form\List2\RAG\Definitions([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionEdit()
    {
        $form = new \Numbers\AI\SDK\Form\RAG\Definitions([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
    public function actionImport()
    {
        $form = new Import([
            'model' => '\Numbers\AI\SDK\Form\RAG\Definitions',
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
}
