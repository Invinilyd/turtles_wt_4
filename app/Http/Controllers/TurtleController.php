<?php

namespace App\Http\Controllers;

use App\Models\Turtle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class TurtleController extends Controller
{
    // Отображение списка
    public function index(?User $user = null)
    {
        if ($user === null) {
            if (Auth::check() && Auth::user()->is_admin) {
                $turtles = Turtle::withTrashed()->get();
            } else {
                $turtles = Turtle::all();
            }
        } else {
            $turtles = $user->turtles;
        }

        return view('turtles.index', compact('turtles'));
    }

    // Открытие формы добавления
    public function create()
    {
        return view('turtles.form');
    }

    // Сохранение новой черепахи
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'latin_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'discovery_date' => 'nullable|date',
        ]);

        // Сохраняем изображение
        $validated['image'] = $this->storeResizedImage(
            $request->file('image')
        );

        Turtle::create($validated);

        return redirect()
            ->route('turtles.index')
            ->with('success', 'Черепаха успешно добавлена!');
    }

    // Отображение подробной информации
    public function show(Request $request, Turtle $turtle)
    {
        if ($request->ajax()) {
            return view('turtles.show', compact('turtle'));
        }

        return redirect()->route('turtles.index');
    }

    // Открытие формы редактирования
    public function edit(Turtle $turtle)
    {
        return view('turtles.form', compact('turtle'));
    }

    // Сохранение изменений
    public function update(Request $request, Turtle $turtle)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'latin_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'discovery_date' => 'nullable|date',
        ]);

        // Запоминаем путь старого изображения
        $oldImage = $turtle->image;

        
        unset($validated['image']);

        // Если загружено новое изображение
        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeResizedImage(
                $request->file('image')
            );
        }

        $turtle->update($validated);

        // Удаляем старое изображение
        if (
            isset($validated['image']) &&
            $this->isManagedImage($oldImage)
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('turtles.index')
            ->with('success', 'Данные черепахи обновлены!');
    }

    // Мягкое удаление 
    public function destroy(Turtle $turtle)
    {
        
        $turtle->delete();

        return redirect()
            ->route('turtles.index')
            ->with('success', 'Черепаха успешно удалена!');
    }

    // Восстановление мягко удалённой черепахи
    public function restore(Request $request, int $id)
    {
        if (!Auth::check()) {
            abort(401);
        }

        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $turtle = Turtle::onlyTrashed()->findOrFail($id);

        $turtle->restore();

        return redirect()
            ->route('turtles.index')
            ->with('success', 'Черепаха успешно восстановлена!');
    }

    // Окончательное удаление черепахи
    public function purge(Request $request, int $id)
    {
        if (!Auth::check()) {
            abort(401);
        }

        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $turtle = Turtle::onlyTrashed()->findOrFail($id);

        $image = $turtle->image;

        $turtle->forceDelete();

        if ($this->isManagedImage($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('turtles.index')
            ->with('success', 'Черепаха окончательно удалена!');
    }
    // Изменение размера и сохранение изображения
    private function storeResizedImage(UploadedFile $image): string
    {
        $mime = $image->getMimeType();

        $extensions = [
            'image/jpg' => 'jpg',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mime])) {
            throw new RuntimeException('Неподдерживаемый формат изображения.');
        }

        // Открываем загруженное изображение
        $source = imagecreatefromstring(
            file_get_contents($image->getRealPath())
        );

        if (!$source) {
            throw new RuntimeException('Не удалось обработать изображение.');
        }

        // исходные размеры
        $width = imagesx($source);
        $height = imagesy($source);

        // Максимальная ширина и высота
        $maxSize = 800;

        // Рассчитываем новые размеры, сохраняя пропорции
        $ratio = min(
            $maxSize / $width,
            $maxSize / $height,
            1
        );

        $newWidth = (int) round($width * $ratio);
        $newHeight = (int) round($height * $ratio);

        // Создаём новое изображение
        $resized = imagecreatetruecolor($newWidth, $newHeight);

        // сохранение прозрачности PNG и WebP
        imagealphablending($resized, false);
        imagesavealpha($resized, true);

        if ($mime === 'image/jpeg') {
            $background = imagecolorallocate($resized, 255, 255, 255);
        } else {
            $background = imagecolorallocatealpha(
                $resized,
                0,
                0,
                0,
                127
            );
        }

        imagefill($resized, 0, 0, $background);

        // Уменьшаем изображение
        imagecopyresampled(
            $resized,
            $source,
            0,
            0,
            0,
            0,
            $newWidth,
            $newHeight,
            $width,
            $height
        );

        // Подготавливаем имя файла
        $extension = $extensions[$mime];
        $filename = Str::uuid() . '.' . $extension;
        $path = 'turtles/' . $filename;
        
        // Сохраняем изображение в нужном формате
        ob_start();

        if ($mime === 'image/jpeg') {
            $saved = imagejpeg($resized, null, 85);
        } elseif ($mime === 'image/png') {
            $saved = imagepng($resized, null, 6);
        } else {
            $saved = function_exists('imagewebp')
                ? imagewebp($resized, null, 85)
                : false;
        }

        $contents = ob_get_clean();

        imagedestroy($source);
        imagedestroy($resized);

        if (!$saved || $contents === false) {
            throw new RuntimeException('Не удалось сохранить изображение.');
        }

        // Записываем файл в public-хранилище
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    // Проверяем, что изображение находится в папке turtles
    private function isManagedImage(?string $path): bool
    {
        return $path !== null && str_starts_with($path, 'turtles/');
    }
}
