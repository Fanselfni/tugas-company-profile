<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

abstract class ContentController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $menu;

    protected string $label;

    protected array $fields;

    public function index(): View
    {
        return view('admin.content.index', $this->viewData() + [
            'records' => $this->model::query()->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.content.form', $this->viewData() + ['record' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new $this->model);

        return $this->backToList('Data berhasil ditambahkan.');
    }

    public function edit(int $record): View
    {
        return view('admin.content.form', $this->viewData() + ['record' => $this->find($record)]);
    }

    public function update(Request $request, int $record): RedirectResponse
    {
        $this->save($request, $this->find($record));

        return $this->backToList('Data berhasil diperbarui.');
    }

    public function destroy(int $record): RedirectResponse
    {
        $entry = $this->find($record);
        $entry->delete();
        $this->deleteUploadedImage($entry->getAttribute('image'));

        return $this->backToList('Data berhasil dihapus.');
    }

    protected function imageRules(bool $required): array
    {
        return [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'];
    }

    private function save(Request $request, Model $entry): void
    {
        $rules = [];
        $labels = [];
        foreach ($this->fields as $name => $field) {
            $rules[$name] = $field['type'] === 'file'
                ? $this->imageRules(! $entry->exists && $field['required'])
                : $field['rules'];
            $labels[$name] = strtolower($field['label']);
        }
        $data = $request->validate($rules, [], $labels);
        unset($data['image']);

        $oldImage = $entry->getAttribute('image');
        $newImage = null;
        if (isset($rules['image']) && $request->hasFile('image')) {
            $newImage = $request->file('image')->store('upload/'.$this->menu, 'public');
            if ($newImage === false) {
                throw new RuntimeException('Gambar gagal disimpan.');
            }
            $data['image'] = $newImage;
        }

        try {
            $entry->fill($data)->save();
        } catch (Throwable $exception) {
            $this->deleteUploadedImage($newImage);
            throw $exception;
        }

        if ($newImage !== null) {
            $this->deleteUploadedImage($oldImage);
        }
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'upload/'.$this->menu.'/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function find(int $id): Model
    {
        return $this->model::query()->findOrFail($id);
    }

    private function viewData(): array
    {
        return ['menu' => $this->menu, 'label' => $this->label, 'fields' => $this->fields];
    }

    private function backToList(string $message): RedirectResponse
    {
        return redirect()->route('admin.'.$this->menu.'.index')->with('success', $message);
    }
}
