<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Curator.php';
require_once __DIR__ . '/../helpers/Validator.php';

class CuratorController extends Controller
{
    private $curator;
    private bool $previewMode = false;
    private $categories = ['POTTERY', 'MANUSCRIPT', 'JEWELRY', 'FURNITURE', 'COINS'];

    public function __construct()
    {
        date_default_timezone_set('Africa/Cairo');

        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') != 'Curator') {
            $this->previewMode = true;
            return;
        }

        $this->curator = new Curator($_SESSION['user_id']);
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $items = $this->previewMode ? [] : $this->curator->listMyItems();
        $pending = 0;
        $live = 0;
        $ended = 0;

        foreach ($items as $item) {
            $isEnded = strtotime($item['AuctionEndTime']) <= time();

            if ($item['Status'] == 'Pending') {
                $pending++;
            }
            if ($item['Status'] == 'Active' && !$isEnded) {
                $live++;
            }
            if ($isEnded) {
                $ended++;
            }
        }

        $this->view('Curator/dashboard', [
            'total' => count($items),
            'pending' => $pending,
            'live' => $live,
            'ended' => $ended,
            'latest' => array_slice($items, 0, 5),
            'previewMode' => $this->previewMode,
        ]);
    }

    public function myItems()
    {
        $search = trim($_GET['q'] ?? '');

        $this->view('Curator/my-items', [
            'items' => $this->previewMode ? [] : $this->curator->listMyItems($search),
            'search' => $search,
            'previewMode' => $this->previewMode,
        ]);
    }

    public function create()
    {
        if ($this->previewMode && $_SERVER['REQUEST_METHOD'] == 'POST') {
            http_response_code(403);
            exit('This curator preview is read-only.');
        }

        $item = [
            'Title' => '',
            'Description' => '',
            'InitialPrice' => '',
            'AuctionStartTime' => '',
            'AuctionEndTime' => '',
            'Category' => '',
            'Tags' => '',
            'Image' => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $item = array_merge($item, $this->readForm());
            $errors = $this->checkForm($item);

            $imageError = $this->checkImage(true);
            if ($imageError != '') {
                $errors['image'] = $imageError;
            }

            if (empty($errors)) {
                $item['Image'] = $this->moveImage();
                $this->curator->createItem($item);
                $this->flash('Item created and sent to the admin for approval.');
                $this->redirect('curator/myItems');
            }
        }

        $this->view('Curator/item-form', [
            'item' => $item,
            'errors' => $errors,
            'categories' => $this->categories,
            'isEdit' => false,
            'formAction' => 'curator/create',
            'previewMode' => $this->previewMode,
        ]);
    }

    public function edit($id = '')
    {
        if ($this->previewMode) {
            $this->redirect('curator/myItems');
        }

        $item = $this->curator->getItem($id);

        if (!$item) {
            $this->flash('Item not found.', 'error');
            $this->redirect('curator/myItems');
        }

        if ($item['BidCount'] > 0) {
            $this->flash('This item already has bids, so it cannot be edited.', 'error');
            $this->redirect('curator/myItems');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $form = $this->readForm();
            $errors = $this->checkForm($form);

            $imageError = $this->checkImage(false);
            if ($imageError != '') {
                $errors['image'] = $imageError;
            }

            if (empty($errors)) {
                $form['Image'] = $this->moveImage();
                $this->curator->updateItem($id, $form);

                if ($form['Image'] != '' && !empty($item['Image'])) {
                    $this->deleteImageFile($item['Image']);
                }

                $this->flash('Item updated and sent to the admin for approval again.');
                $this->redirect('curator/myItems');
            }

            $item = array_merge($item, $form);
        }

        $this->view('Curator/item-form', [
            'item' => $item,
            'errors' => $errors,
            'categories' => $this->categories,
            'isEdit' => true,
            'formAction' => 'curator/edit/' . $id,
            'previewMode' => $this->previewMode,
        ]);
    }

    public function delete($id = '')
    {
        if ($this->previewMode) {
            $this->redirect('curator/myItems');
        }

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect('curator/myItems');
        }

        $item = $this->curator->getItem($id);

        if (!$item) {
            $this->flash('Item not found.', 'error');
            $this->redirect('curator/myItems');
        }

        if ($item['BidCount'] > 0) {
            $this->flash('This item already has bids, so it cannot be deleted.', 'error');
            $this->redirect('curator/myItems');
        }

        $this->curator->deleteItem($id);

        if (!empty($item['Image'])) {
            $this->deleteImageFile($item['Image']);
        }

        $this->flash('Item deleted.');
        $this->redirect('curator/myItems');
    }

    public function extend($id = '')
    {
        if ($this->previewMode) {
            $this->redirect('curator/myItems');
        }

        $item = $this->curator->getItem($id);

        if (!$item) {
            $this->flash('Item not found.', 'error');
            $this->redirect('curator/myItems');
        }

        if (strtotime($item['AuctionEndTime']) <= time()) {
            $this->flash('This auction has already ended, so its time cannot be extended.', 'error');
            $this->redirect('curator/myItems');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $newEnd = trim($_POST['end'] ?? '');
            $newTime = strtotime($newEnd);

            if (!$newTime) {
                $error = 'Please choose a valid date and time.';
            } elseif ($newTime <= strtotime($item['AuctionEndTime'])) {
                $error = 'The new end time must be later than the current end time.';
            } else {
                $this->curator->extendAuctionTime($id, $newEnd);
                $this->flash('Auction time extended.');
                $this->redirect('curator/myItems');
            }
        }

        $this->view('Curator/extend', [
            'item' => $item,
            'error' => $error,
            'previewMode' => $this->previewMode,
        ]);
    }

    public function winner($id = '')
    {
        if ($this->previewMode) {
            $this->redirect('curator/myItems');
        }

        $item = $this->curator->getItem($id);

        if (!$item) {
            $this->flash('Item not found.', 'error');
            $this->redirect('curator/myItems');
        }

        $ended = strtotime($item['AuctionEndTime']) <= time();
        $winner = null;
        $bids = [];

        if ($ended) {
            $winner = $this->curator->viewWinningBidder($id);
            $bids = $this->curator->getBids($id);
        }

        $this->view('Curator/winner', [
            'item' => $item,
            'ended' => $ended,
            'winner' => $winner,
            'bids' => $bids,
            'previewMode' => $this->previewMode,
        ]);
    }

    private function readForm()
    {
        return [
            'Title' => trim($_POST['title'] ?? ''),
            'Description' => trim($_POST['description'] ?? ''),
            'InitialPrice' => trim($_POST['price'] ?? ''),
            'AuctionStartTime' => trim($_POST['start'] ?? ''),
            'AuctionEndTime' => trim($_POST['end'] ?? ''),
            'Category' => $_POST['category'] ?? '',
            'Tags' => trim($_POST['tags'] ?? ''),
        ];
    }

    private function checkForm($form)
    {
        $validator = new Validator();
        $validator->required('title', $form['Title'], 'Title is required.');
        $validator->maxLength('title', $form['Title'], 30, 'Title cannot exceed 30 characters.');
        $validator->required('description', $form['Description'], 'Description is required.');
        $validator->maxLength('description', $form['Description'], 500, 'Description cannot exceed 500 characters.');
        $errors = $validator->getErrors();

        if (!ctype_digit($form['InitialPrice']) || $form['InitialPrice'] < 1 || $form['InitialPrice'] > 2000000000) {
            $errors['price'] = 'Price must be a whole number greater than 0.';
        }

        if (!in_array($form['Category'], $this->categories)) {
            $errors['category'] = 'Please choose a category.';
        }

        $start = strtotime($form['AuctionStartTime']);
        $end = strtotime($form['AuctionEndTime']);

        if (!$start) {
            $errors['start'] = 'Please choose a start time.';
        }

        if (!$end) {
            $errors['end'] = 'Please choose an end time.';
        } elseif ($start && $end <= $start) {
            $errors['end'] = 'End time must be after the start time.';
        } elseif ($end <= time()) {
            $errors['end'] = 'End time must be in the future.';
        }

        foreach (explode(',', $form['Tags']) as $tag) {
            if (strlen(trim($tag)) > 35) {
                $errors['tags'] = 'Each tag cannot exceed 35 characters.';
            }
        }

        return $errors;
    }

    private function checkImage($required)
    {
        $file = $_FILES['image'] ?? null;

        if (!$file || $file['error'] == UPLOAD_ERR_NO_FILE) {
            return $required ? 'Image is required.' : '';
        }

        if ($file['error'] != UPLOAD_ERR_OK || $file['size'] > 2097152) {
            return 'Image must be smaller than 2MB.';
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp']) || !getimagesize($file['tmp_name'])) {
            return 'Image must be a jpg, png or webp file.';
        }

        return '';
    }

    private function moveImage()
    {
        $file = $_FILES['image'] ?? null;

        if (!$file || $file['error'] == UPLOAD_ERR_NO_FILE) {
            return '';
        }

        $folder = __DIR__ . '/../../public/uploads/items/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $name = uniqid() . '.' . strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        move_uploaded_file($file['tmp_name'], $folder . $name);

        return $name;
    }

    private function deleteImageFile($name)
    {
        $path = __DIR__ . '/../../public/uploads/items/' . $name;

        if (is_file($path)) {
            unlink($path);
        }
    }

    private function flash($text, $type = 'success')
    {
        $_SESSION['flash'] = ['text' => $text, 'type' => $type];
    }

    private function redirect($path)
    {
        header('Location: ' . BASE_URL . 'index.php?url=' . $path);
        exit;
    }
}
