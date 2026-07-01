<?php

    namespace QCubed\Plugin;

    require_once __DIR__ . '/AppToastGen.php';

    use QCubed\Project\Control\FormBase;
    use QCubed\Project\Control\ControlBase;
    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\QString;

    /**
     * Class AppToast
     *
     * @package QCubed\Plugin
     */
    class AppToast extends AppToastGen
    {
        /**
         * Constructor for the class.
         *
         * @param ControlBase|FormBase $objParentObject The parent object to which this control belongs.
         * @param string|null $strControlId Optional control ID for this instance.
         *
         * @return void
         * @throws Caller
         */
        public function __construct(ControlBase|FormBase $objParentObject, ?string $strControlId = null)
        {
            parent::__construct($objParentObject, $strControlId);
            $this->registerFiles();
        }

        /**
         * Registers required CSS and JavaScript files for the AppToast control.
         *
         * @return void
         * @throws Caller
         */
        protected function registerFiles(): void
        {
            $this->AddCssFile(QCUBED_APPTOAST_ASSETS_URL . "/css/toastify.css");
            $this->AddCssFile(QCUBED_APPTOAST_ASSETS_URL . "/css/app-toast.css");
            $this->AddJavascriptFile(QCUBED_APPTOAST_ASSETS_URL . "/js/toastify.js");
            $this->AddJavascriptFile(QCUBED_APPTOAST_ASSETS_URL . "/js/app-toast.js");
        }
    }