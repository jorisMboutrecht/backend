<?php

class SmartphoneController extends BaseController
{
    private $smartphoneModel;

    public function __construct()
    {
        $this->smartphoneModel = $this->model('Smartphone');
    }

    public function index($display = 'none', $message = '')
    {
        $this->view('smartphone/index', [
            'title' => 'Overzicht Smartphones',
            'display' => $display,
            'message' => $message,
            'result' => $this->smartphoneModel->getAllSmartphones()
        ]);
    }

    public function delete($id)
    {
        $this->smartphoneModel->delete($id);
        header('Location: ' . URLROOT . '/SmartphoneController/index');
        exit;
    }

    public function create()
    {
        $data = ['title' => 'Nieuwe smartphone toevoegen', 'display' => 'none', 'message' => '', 'errors' => []];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data['errors'] = $this->validate($_POST);
            if (!$data['errors']) {
                $this->smartphoneModel->create($_POST);
                header('Location: ' . URLROOT . '/SmartphoneController/index');
                exit;
            }
        }
        $this->view('smartphone/create', $data);
    }

    public function update($id = null)
    {
        $smartphone = $this->smartphoneModel->getSmartphonesById($id);
        if (!$smartphone) {
            header('Location: ' . URLROOT . '/SmartphoneController/index');
            exit;
        }
        $data = ['title' => 'Wijzig smartphone', 'display' => 'none', 'message' => '', 'errors' => [], 'smartphone' => $smartphone];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data['errors'] = $this->validate($_POST);
            if (!$data['errors']) {
                $this->smartphoneModel->update($id, $_POST);
                header('Location: ' . URLROOT . '/SmartphoneController/index');
                exit;
            }
        }
        $this->view('smartphone/update', $data);
    }

    private function validate($input)
    {
        $errors = [];
        foreach (['merk' => 'Merk', 'model' => 'Model', 'besturingssysteem' => 'Besturingssysteem'] as $field => $label) {
            $value = trim($input[$field] ?? '');
            if ($value === '') $errors[$field] = 'Voer ' . strtolower($label) . ' in';
            elseif (strlen($value) > ($field === 'besturingssysteem' ? 25 : 50)) $errors[$field] = $label . ' is te lang';
        }
        $price = $input['prijs'] ?? '';
        if ($price === '' || !is_numeric($price) || $price < 0 || $price > 9999.99) $errors['prijs'] = 'Voer een geldige prijs in (0 tot 9999,99)';
        $memory = $input['geheugen'] ?? '';
        if ($memory === '' || filter_var($memory, FILTER_VALIDATE_INT) === false || $memory < 0 || $memory > 4000) $errors['geheugen'] = 'Voer een heel geheugen in van 0 tot 4000 GB';
        $screen = $input['schermgrootte'] ?? '';
        if ($screen === '' || !is_numeric($screen) || $screen < 0 || $screen > 10) $errors['schermgrootte'] = 'Voer een geldige schermgrootte in (0 tot 10 inch)';
        $pixels = $input['megapixels'] ?? '';
        if ($pixels === '' || filter_var($pixels, FILTER_VALIDATE_INT) === false || $pixels < 0 || $pixels > 999) $errors['megapixels'] = 'Voer een heel aantal megapixels in (0 tot 999)';
        $date = $input['releasedatum'] ?? '';
        $parsedDate = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) $errors['releasedatum'] = 'Voer een geldige datum in (jjjj-mm-dd)';
        return $errors;
    }
}
