<?php

    namespace QCubed\Plugin;

    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\Project\Control\ControlBase;
    use QCubed\Project\Application;
    
    /**
     * Abstract class AppToastGen provides the base structure for implementing a customizable toast notification system.
     * It extends ControlBase to leverage its control functionalities and adds specialized options for defining
     * toast-specific attributes such as duration, position, and styling.
     *
     * @property string $Text The text content of the toast notification.
     * @property string $Type The type of the toast notification (success, warning, error, or info).
     * @property int $Duration The duration of the toast notification in milliseconds.
     * @property string $Gravity The gravity of the toast notification (top or bottom).
     * @property string $Position The position of the toast notification (left, right, or center).
     * @property bool $Close Whether to display a close button in the toast notification.
     * @property bool $StopOnFocus Whether to stop the toast notification from fading out when the user focuses on it.
     * @property bool $EscapeMarkup Whether to escape HTML characters in the toast notification text.
     * @property array $Offset An array containing the x and y offsets for the toast notification position.
     */
    abstract class AppToastGen extends ControlBase
    {
        protected string $strText = '';
        protected string $strType = 'info';

        protected int $intDuration = 3500;
        protected string $strGravity = 'top';
        protected string $strPosition = 'right';
        protected bool $blnClose = false;
        protected bool $blnStopOnFocus = true;
        protected bool $blnEscapeMarkup = true;
        protected array $arrOffset = ['x' => 0, 'y' => 0];

        /**
         * Generates and returns the HTML representation of the control.
         *
         * @return string The HTML string for the control.
         */
        protected function getControlHtml(): string
        {
            return '';
        }

        /**
         * Parses and processes the POST data received in a request.
         *
         * @return void
         */
        public function parsePostData(): void
        {
        }

        /**
         * Validates the required conditions or rules and returns a boolean result.
         *
         * @return bool True if validation passes, false otherwise.
         */
        public function validate(): bool
        {
            return true;
        }

        /**
         * Retrieves the configuration options for application toast notifications.
         *
         * @return array An associative array containing toast notification settings such as duration, gravity, position, and other relevant options.
         */
        protected function getAppToastOptions(): array
        {
            return [
                'duration' => $this->intDuration,
                'gravity' => $this->strGravity,
                'position' => $this->strPosition,
                'close' => $this->blnClose,
                'stopOnFocus' => $this->blnStopOnFocus,
                'escapeMarkup' => $this->blnEscapeMarkup,
                'offset' => $this->arrOffset,
            ];
        }

        /**
         * Displays a toast notification with specified text and type.
         * Ensures the text is not empty and determines the type of notification
         * based on predefined categories. Executes the relevant JavaScript
         * to display the toast notification in the application.
         *
         * @return void
         * @throws Caller
         */
        public function showToast(): void
        {
            if (trim($this->strText) === '') {
                return;
            }

            $type = in_array($this->strType, ['success', 'warning', 'error', 'info'], true)
                ? $this->strType
                : 'info';

            $options = json_encode(
                $this->getAppToastOptions(),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            $text = json_encode(
                $this->strText,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            Application::executeJavaScript(sprintf(
                'if (window.AppToast) { window.AppToast.%s(%s, %s); }',
                $type,
                $text,
                $options
            ));
        }

        /**
         * Magic method to get the value of a property dynamically.
         *
         * @param string $strName The name of the property being accessed.
         *
         * @return mixed The value of the corresponding property if it exists, else delegates to the parent::__get
         *     method.
         * @throws Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'Text' => $this->strText,
                'Type' => $this->strType,
                'Duration' => $this->intDuration,
                'Gravity' => $this->strGravity,
                'Position' => $this->strPosition,
                'Close' => $this->blnClose,
                'StopOnFocus' => $this->blnStopOnFocus,
                'EscapeMarkup' => $this->blnEscapeMarkup,
                'Offset' => $this->arrOffset,
                default => parent::__get($strName),
            };
        }

        /**
         * Overrides the magic method __set to handle setting various properties of the class.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the specified property.
         *
         * @return void
         * @throws Caller
         * @throws InvalidCast
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case 'Text':
                    $this->strText = (string)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'Type':
                    $this->strType = (string)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'Duration':
                    $this->intDuration = max(0, (int)$mixValue);
                    $this->blnModified = true;
                    break;

                case 'Gravity':
                    $this->strGravity = (string)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'Position':
                    $this->strPosition = (string)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'Close':
                    $this->blnClose = (bool)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'StopOnFocus':
                    $this->blnStopOnFocus = (bool)$mixValue;
                    $this->blnModified = true;

                    break;

                case 'EscapeMarkup':
                    $this->blnEscapeMarkup = (bool)$mixValue;
                    $this->blnModified = true;
                    break;

                case 'Offset':
                    $this->arrOffset = (array)$mixValue;
                    $this->blnModified = true;
                    break;

                default:
                    parent::__set($strName, $mixValue);
            }
        }
    }