<?php

class SneakersController extends BaseController
{
    private $sneakersModel;

    public function __construct()
    {
        $this->sneakersModel = $this->model('Sneakers');
    }

    public function index($display = 'none', $message = '')
    {
        $this->view('sneakers/index', [
            'title' => 'Overzicht Sneakers',
            'display' => $display,
            'message' => $message,
            'result' => $this->sneakersModel->getAllSneakers()
        ]);
    }

    public function delete($id)
    {
        $this->sneakersModel->delete($id);
        header('Location: ' . URLROOT . '/SneakersController/index');
        exit;
    }

    public function create()
    {
        $data = ['title' => 'Nieuwe sneaker toevoegen', 'display' => 'none', 'message' => '', 'errors' => []];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data['errors'] = $this->validate($_POST);
            if (!$data['errors']) {
                $this->sneakersModel->create($_POST);
                header('Location: ' . URLROOT . '/SneakersController/index');
                exit;
            }
        }
        $this->view('sneakers/create', $data);
    }

    public function update($id = null)
    {
        $sneaker = $this->sneakersModel->getSneakerById($id);
        if (!$sneaker) {
            header('Location: ' . URLROOT . '/SneakersController/index');
            exit;
        }
        $data = ['title' => 'Wijzig sneaker', 'display' => 'none', 'message' => '', 'errors' => [], 'sneaker' => $sneaker];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data['errors'] = $this->validate($_POST);
            if (!$data['errors']) {
                $this->sneakersModel->update($id, $_POST);
                header('Location: ' . URLROOT . '/SneakersController/index');
                exit;
            }
        }
        $this->view('sneakers/update', $data);
    }

    private function validate($input)
    {
        $errors = [];
        foreach (['merk' => 'Merk', 'model' => 'Model', 'type' => 'Type', 'materiaal' => 'Materiaal'] as $field => $label) {
            $value = trim($input[$field] ?? '');
            if ($value === '') $errors[$field] = 'Voer ' . strtolower($label) . ' in';
            elseif (strlen($value) > ($field === 'type' ? 25 : 50)) $errors[$field] = $label . ' is te lang';
        }
        $price = $input['prijs'] ?? '';
        if ($price === '' || !is_numeric($price) || $price < 0 || $price > 9999.99) $errors['prijs'] = 'Voer een geldige prijs in (0 tot 9999,99)';
        $weight = $input['gewicht'] ?? '';
        if ($weight === '' || filter_var($weight, FILTER_VALIDATE_INT) === false || $weight < 0 || $weight > 500) $errors['gewicht'] = 'Voer een heel gewicht in van 0 tot 500 gram';
        $date = $input['releasedatum'] ?? '';
        $parsedDate = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) $errors['releasedatum'] = 'Voer een geldige datum in (jjjj-mm-dd)';
        return $errors;
    }
}
