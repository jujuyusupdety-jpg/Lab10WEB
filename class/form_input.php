<?php
class Form
{
    private $fields = [];

    public function addField($name, $label, $type = "text")
    {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type
        ];
    }

    public function render()
    {
        echo '<form method="POST">';

        foreach ($this->fields as $field) {
            echo '<p>';
            echo '<label>' . $field["label"] . '</label><br>';
            echo '<input type="' . $field["type"] . '" name="' . $field["name"] . '">';
            echo '</p>';
        }

        echo '<button type="submit" name="submit">Kirim</button>';
        echo '</form>';
    }
}
?>