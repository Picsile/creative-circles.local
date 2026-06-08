<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">
    <div class="row">
        <div class="col-lg-5 border rounded-5 p-5 shadow-sm">

            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

            <h3 class="mb-3"><?= Html::encode($this->title) ?></h3>

            <?= $form->field($model, 'full_name')->textInput(['autofocus' => true]) ?>

            <?= $form->field($model, 'login') ?>

            <?= $form->field($model, 'password')->passwordInput() ?>

            <?= $form->field($model, 'phone')->widget(\yii\widgets\MaskedInput::class, [
                'mask' => '8(999)999-99-99',
            ]) ?>
            
            <?= $form->field($model, 'email') ?>

            <div class="form-group mt-4">
                <?= Html::submitButton('Создать пользователя', ['class' => 'py-2 w-100 btn text-white', 'name' => 'contact-button', 'style' => 'background-color: #7C4DFF; height: 46px;']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>