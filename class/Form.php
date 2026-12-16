<?php
/**
 * Class Form - membangun dan menampilkan form HTML sederhana.
 *
 * Contoh:
 *   $form = new Form(BASE_URL . "/artikel/tambah", "Simpan");
 *   $form->addField("judul", "Judul");
 *   $form->addField("isi", "Isi", "textarea");
 *   $form->addField("password", "Password", "password");
 *   $form->displayForm();
 */
class Form
{
    private $action;
    private $submit;
    private $fields = [];

    public function __construct($action, $submit = "Submit")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name  atribut name (juga id)
     * @param string $label teks label
     * @param string $type  text | email | password | textarea | ...
     * @param string $value nilai awal (otomatis di-escape saat ditampilkan)
     * @param array  $attrs atribut tambahan, mis. ["required" => true, "minlength" => 8]
     */
    public function addField($name, $label, $type = "text", $value = "", $attrs = [])
    {
        $this->fields[] = [
            "name"  => $name,
            "label" => $label,
            "type"  => $type,
            "value" => $value,
            "attrs" => $attrs,
        ];
    }

    public function displayForm()
    {
        echo '<form method="post" action="' . $this->esc($this->action) . '">';
        foreach ($this->fields as $f) {
            $name  = $this->esc($f["name"]);
            $extra = $this->attributes($f["attrs"]);

            echo '<div class="field">';
            echo '<label for="' . $name . '">' . $this->esc($f["label"]) . '</label>';
            if ($f["type"] === "textarea") {
                echo '<textarea id="' . $name . '" name="' . $name . '" rows="6"' . $extra . '>'
                    . $this->esc($f["value"]) . '</textarea>';
            } else {
                $value = $f["type"] === "password" ? "" : $this->esc($f["value"]);
                echo '<input type="' . $this->esc($f["type"]) . '" id="' . $name . '" name="' . $name
                    . '" value="' . $value . '"' . $extra . '>';
            }
            echo '</div>';
        }
        echo '<button type="submit">' . $this->esc($this->submit) . '</button>';
        echo '</form>';
    }

    private function attributes($attrs)
    {
        $out = "";
        foreach ($attrs as $key => $val) {
            if ($val === true) {
                $out .= " " . $this->esc($key);
            } elseif ($val !== false && $val !== null) {
                $out .= " " . $this->esc($key) . '="' . $this->esc($val) . '"';
            }
        }
        return $out;
    }

    private function esc($v)
    {
        return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
    }
}
