<?php
class Form
{
    private $action;
    private $method;
    private $fields = [];

    public function __construct($action = "", $method = "post")
    {
        $this->action = $action;
        $this->method = $method;
    }

    public function text($name, $label, $value = "", $required = false)
    {
        $req = $required ? "required" : "";
        $this->fields[] = "
            <div class='form-group'>
                <label for='{$name}'>{$label}</label>
                <input type='text' name='{$name}' id='{$name}' value='" . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . "' {$req}>
            </div>";
        return $this;
    }

    public function email($name, $label, $value = "", $required = false)
    {
        $req = $required ? "required" : "";
        $this->fields[] = "
            <div class='form-group'>
                <label for='{$name}'>{$label}</label>
                <input type='email' name='{$name}' id='{$name}' value='" . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . "' {$req}>
            </div>";
        return $this;
    }

    public function password($name, $label, $required = false, $minlength = 0)
    {
        $req = $required ? "required" : "";
        $min = $minlength > 0 ? "minlength='{$minlength}'" : "";
        $this->fields[] = "
            <div class='form-group'>
                <label for='{$name}'>{$label}</label>
                <input type='password' name='{$name}' id='{$name}' {$req} {$min}>
            </div>";
        return $this;
    }

    public function textarea($name, $label, $value = "", $required = false)
    {
        $req = $required ? "required" : "";
        $this->fields[] = "
            <div class='form-group'>
                <label for='{$name}'>{$label}</label>
                <textarea name='{$name}' id='{$name}' rows='5' {$req}>" . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . "</textarea>
            </div>";
        return $this;
    }

    public function submit($label = "Submit")
    {
        $this->fields[] = "<button type='submit'>{$label}</button>";
        return $this;
    }

    public function render()
    {
        $html = "<form method='{$this->method}' action='{$this->action}'>";
        foreach ($this->fields as $field) {
            $html .= $field;
        }
        $html .= "</form>";
        return $html;
    }
}
?>
