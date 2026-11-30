<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $extra: ["required" => true, "default" => "nilai"]
     */
    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "extra" => $extra
        ];
    }

    // Nilai yang ditampilkan kembali (mis. setelah validasi gagal / saat ubah data)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan kesalahan per field; kunci "_umum" untuk pesan umum
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function value($field)
    {
        $name = $field["name"];
        if (array_key_exists($name, $this->values)) return $this->values[$name];
        return $field["extra"]["default"] ?? "";
    }

    public function displayForm()
    {
        if (!empty($this->errors["_umum"])) {
            echo '<p style="color:#b00020">' . $this->e($this->errors["_umum"]) . '</p>';
        }
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $val  = $this->value($field);
            $req  = !empty($field["extra"]["required"]) ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4" cols="40"' . $req . '>'
                        . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selected = array_map('strval', (array)$val);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $selected, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    // password tidak pernah ditampilkan kembali
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<br><small style="color:#b00020">'
                    . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
