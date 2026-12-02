<?php
/**
 * class/Form.php
 *
 * Class library untuk menghasilkan form HTML secara dinamis.
 * Tipe field: text, password, textarea, select, radio, checkbox, date.
 *
 * Cara pakai:
 *   $form = new Form("simpan.php", "Simpan Data");
 *   $form->addField("nama", "Nama Lengkap");
 *   $form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen"]);
 *   $form->displayForm();
 *
 * Tambahan untuk Latihan 2 dan tugas integrasi:
 *   - $attributes pada addField(): required, default, placeholder
 *   - setValues()  : mengisi ulang form (data POST atau data dari database)
 *   - setErrors()  : menampilkan pesan kesalahan per field
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];
    private $valuesSet = false;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name       atribut name pada input
     * @param string $label      teks label
     * @param string $type       text|textarea|select|radio|checkbox|password|date
     * @param array  $options    pilihan untuk select/radio/checkbox: ["nilai" => "Teks"]
     * @param array  $attributes ["required" => true, "default" => "...", "placeholder" => "..."]
     */
    public function addField($name, $label, $type = "text", $options = [], $attributes = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"       => $name,
            "label"      => $label,
            "type"       => $type,
            "options"    => $options,
            "attributes" => $attributes,
        ];
    }

    /**
     * Mengisi nilai form (mis. $_POST atau satu baris dari database).
     * Setelah dipanggil, nilai "default" tidak dipakai lagi, sehingga checkbox yang
     * sengaja dikosongkan pengguna tidak tercentang kembali.
     */
    public function setValues(array $values)
    {
        $this->values = $values;
        $this->valuesSet = true;
    }

    /** Pesan kesalahan per field: ["nama_field" => "Pesan"]. */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    /** Escaping HTML untuk semua nilai yang dicetak. */
    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    /** Nilai yang ditampilkan untuk sebuah field. */
    private function value(array $field)
    {
        $name = $field["name"];

        if ($this->valuesSet) {
            $value = $this->values[$name] ?? "";
        } elseif (isset($field["attributes"]["default"])) {
            $value = $field["attributes"]["default"];
        } else {
            $value = "";
        }

        if ($field["type"] === "checkbox") {
            if (!is_array($value)) {
                $value = ($value === "" || $value === null) ? [] : [$value];
            }
            return array_map("strval", array_filter($value, "is_scalar"));
        }

        return is_array($value) ? "" : $value;
    }

    private function required(array $field)
    {
        return !empty($field["attributes"]["required"]) ? " required" : "";
    }

    private function placeholder(array $field)
    {
        if (empty($field["attributes"]["placeholder"])) {
            return "";
        }
        return ' placeholder="' . $this->e($field["attributes"]["placeholder"]) . '"';
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="post">';
        echo "<table>";

        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $id    = "field_" . $name;
            $value = $this->value($field);
            $label = $this->e($field["label"]);

            if (!empty($field["attributes"]["required"])) {
                $label .= ' <span style="color:#b00020">*</span>';
            }

            echo '<tr><td><label for="' . $id . '">' . $label . "</label></td><td>";

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $id . '" name="' . $name . '" rows="5" cols="40"'
                       . $this->required($field) . $this->placeholder($field) . ">"
                       . $this->e($value) . "</textarea>";
                    break;

                case "select":
                    echo '<select id="' . $id . '" name="' . $name . '"' . $this->required($field) . ">";
                    if (!empty($field["attributes"]["placeholder"])) {
                        echo '<option value="">' . $this->e($field["attributes"]["placeholder"]) . "</option>";
                    }
                    foreach ($field["options"] as $v => $text) {
                        $selected = ((string) $v === (string) $value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . ">"
                           . $this->e($text) . "</option>";
                    }
                    echo "</select>";
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $text) {
                        $checked = ((string) $v === (string) $value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"'
                           . $checked . $this->required($field) . "> " . $this->e($text) . "</label> ";
                    }
                    break;

                case "checkbox":
                    // required tidak dipasang pada checkbox: browser akan mewajibkan SEMUA kotak dicentang.
                    // Validasi "minimal satu pilihan" dilakukan di sisi server.
                    foreach ($field["options"] as $v => $text) {
                        $checked = in_array((string) $v, $value, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"'
                           . $checked . "> " . $this->e($text) . "</label> ";
                    }
                    break;

                default: // text, password, date
                    // Password tidak pernah ditampilkan kembali ke form.
                    $isi = ($field["type"] === "password") ? "" : $this->e($value);
                    echo '<input type="' . $field["type"] . '" id="' . $id . '" name="' . $name
                       . '" value="' . $isi . '"' . $this->required($field) . $this->placeholder($field) . ">";
                    break;
            }

            if (isset($this->errors[$field["name"]])) {
                echo '<br><span style="color:#b00020;font-size:0.9em">'
                   . $this->e($this->errors[$field["name"]]) . "</span>";
            }

            echo "</td></tr>";
        }

        echo '<tr><td></td><td><button type="submit">' . $this->e($this->submit) . "</button></td></tr>";
        echo "</table>";
        echo "</form>";
    }
}
