<?php

class Form
{
    private $fields = [];

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "value" => $value
        ];
    }

    public function render()
    {
        foreach ($this->fields as $field) {
            echo '<p>';

            echo '<label>' . htmlspecialchars($field["label"]) . '</label><br>';

            echo '<input type="' . htmlspecialchars($field["type"]) . '"
                  name="' . htmlspecialchars($field["name"]) . '"
                  value="' . htmlspecialchars($field["value"]) . '"
                  required>';

            echo '</p>';
        }
    }
}
?>