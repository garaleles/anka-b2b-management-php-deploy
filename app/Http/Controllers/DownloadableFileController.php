<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDownloadableFileRequest;
use App\Http\Requests\UpdateDownloadableFileRequest;
use App\Http\Requests\UploadFileRequest;
use App\Services\DownloadableFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class DownloadableFileController extends Controller
{
    public function __construct(
        private DownloadableFileService $downloadableFileService
    ) {}

    /**
     * Display a listing of downloadable files
     */
    public function index(Request $request): InertiaResponse|JsonResponse
    {
        $filters = [
            'category' => $request->string('category')->value(),
            'is_public' => $request->has('is_public') ? $request->boolean('is_public') : null,
            'show_in_header' => $request->has('show_in_header') ? $request->boolean('show_in_header') : null,
            'search' => $request->string('search')->trim()->value(),
        ];

        $files = $this->downloadableFileService->findAll(array_filter($filters, function($value) {
            return $value !== null && $value !== '';
        }));

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $files
            ]);
        }

        return Inertia::render('Admin/Settings/DownloadableFiles', [
            'files' => $files,
            'filters' => $filters,
            'categories' => $this->downloadableFileService->getCategoriesWithCounts()
        ]);
    }

    /**
     * Show the form for creating a new downloadable file
     */
    public function create(): InertiaResponse
    {
        return Inertia::render('DownloadableFiles/Create', [
            'categories' => $this->downloadableFileService->getCategoriesWithCounts()
        ]);
    }

    /**
     * Store a newly created downloadable file
     */
    public function store(CreateDownloadableFileRequest $request): JsonResponse|InertiaResponse
    {
        try {
            $data = $request->validated();
            
            // Authenticated user'ı uploaded_by olarak ekle
            $uploadedById = auth()->check() ? auth()->id() : null;

            $file = $this->downloadableFileService->create($data, $uploadedById);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dosya başarıyla oluşturuldu',
                    'data' => $file->load(['uploadedBy'])
                ], 201);
            }

            // WEB isteği ise redirect yap
            return redirect()->route('downloadable-files.index')
                ->with('success', 'Dosya başarıyla yüklendi');

        } catch (InvalidArgumentException $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['file' => $e->getMessage()])
                ->withInput();

        } catch (\Exception $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya oluşturulurken bir hata oluştu: ' . $e->getMessage()
                ], 500);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya oluşturulurken bir hata oluştu'])
                ->withInput();
        }
    }

    /**
     * Upload a new file
     */
    public function upload(UploadFileRequest $request): JsonResponse
    {
        try {
            $file = $request->file('file');
            $data = $request->validated();
            unset($data['file']); // Remove file from data array
            
            // Authenticated user'ı uploaded_by olarak ekle
            $uploadedById = auth()->check() ? auth()->id() : null;

            $downloadableFile = $this->downloadableFileService->uploadFile($file, $data, $uploadedById);

            return response()->json([
                'success' => true,
                'message' => 'Dosya başarıyla yüklendi',
                'data' => $downloadableFile->load(['uploadedBy'])
            ], 201);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dosya yüklenirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Display public files
     */
    public function public(Request $request): InertiaResponse|JsonResponse
    {
        $filters = [
            'category' => $request->string('category')->value(),
            'search' => $request->string('search')->trim()->value(),
        ];

        $files = $this->downloadableFileService->findPublic(array_filter($filters));

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $files
            ]);
        }

        return Inertia::render('DownloadableFiles/Public', [
            'files' => $files,
            'filters' => $filters,
            'categories' => $this->downloadableFileService->getCategoriesWithCounts()
        ]);
    }

    /**
     * Display header files
     */
    public function header(): JsonResponse
    {
        $files = $this->downloadableFileService->findHeaderFiles();

        return response()->json([
            'success' => true,
            'data' => $files
        ]);
    }

    /**
     * Display files by category
     */
    public function category(Request $request, string $category): InertiaResponse|JsonResponse
    {
        $files = $this->downloadableFileService->findByCategory($category);

        // API isteği ise JSON döndür
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $files
            ]);
        }

        return Inertia::render('DownloadableFiles/Category', [
            'files' => $files,
            'category' => $category,
            'categories' => $this->downloadableFileService->getCategoriesWithCounts()
        ]);
    }

    /**
     * Display the specified downloadable file
     */
    public function show(Request $request, string $id): InertiaResponse|JsonResponse
    {
        try {
            $file = $this->downloadableFileService->findOne($id);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $file
                ]);
            }

            return Inertia::render('DownloadableFiles/Show', [
                'file' => $file
            ]);

        } catch (ModelNotFoundException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            abort(404, $e->getMessage());
        }
    }

    /**
     * Download the specified file
     */
    public function download(string $id): StreamedResponse|JsonResponse
    {
        try {
            $file = $this->downloadableFileService->findOne($id);
            
            // İndirme sayısını artır
            $this->downloadableFileService->incrementDownloadCount($id);

            // Dosya var mı kontrol et
            if (!Storage::disk('public')->exists($file->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya bulunamadı'
                ], 404);
            }

            // Dosyayı indir
            return Storage::disk('public')->download(
                $file->file_path,
                $file->original_file_name,
                [
                    'Content-Type' => $file->file_type,
                ]
            );

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dosya indirilirken bir hata oluştu'
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified downloadable file
     */
    public function edit(string $id): InertiaResponse
    {
        try {
            $file = $this->downloadableFileService->findOne($id);

            return Inertia::render('DownloadableFiles/Edit', [
                'file' => $file,
                'categories' => $this->downloadableFileService->getCategoriesWithCounts()
            ]);

        } catch (ModelNotFoundException $e) {
            abort(404, $e->getMessage());
        }
    }

    /**
     * Update the specified downloadable file
     */
    public function update(UpdateDownloadableFileRequest $request, string $id): JsonResponse|InertiaResponse
    {
        try {
            $data = $request->validated();

            $file = $this->downloadableFileService->update($id, $data);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dosya başarıyla güncellendi',
                    'data' => $file
                ]);
            }

            // WEB isteği ise redirect yap
            return redirect()->route('downloadable-files.index')
                ->with('success', 'Dosya başarıyla güncellendi');

        } catch (InvalidArgumentException $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => $e->getMessage()])
                ->withInput();

        } catch (ModelNotFoundException $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya bulunamadı'])
                ->withInput();

        } catch (\Exception $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya güncellenirken bir hata oluştu'
                ], 500);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya güncellenirken bir hata oluştu'])
                ->withInput();
        }
    }

    /**
     * Remove the specified downloadable file
     */
    public function destroy(Request $request, string $id): JsonResponse|InertiaResponse
    {
        try {
            $this->downloadableFileService->remove($id);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dosya başarıyla silindi'
                ], 204);
            }

            // WEB isteği ise redirect yap
            return redirect()->route('downloadable-files.index')
                ->with('success', 'Dosya başarıyla silindi');

        } catch (ModelNotFoundException $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya bulunamadı']);

        } catch (\Exception $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya silinirken bir hata oluştu'
                ], 500);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya silinirken bir hata oluştu']);
        }
    }

    /**
     * Toggle public status
     */
    public function togglePublic(Request $request, string $id): JsonResponse|InertiaResponse
    {
        try {
            $file = $this->downloadableFileService->togglePublic($id);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dosya durumu başarıyla güncellendi',
                    'data' => $file
                ]);
            }

            // WEB isteği ise redirect yap
            return redirect()->route('downloadable-files.index')
                ->with('success', 'Dosya durumu başarıyla güncellendi');

        } catch (ModelNotFoundException $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya bulunamadı']);

        } catch (\Exception $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya durumu güncellenirken bir hata oluştu'
                ], 500);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya durumu güncellenirken bir hata oluştu']);
        }
    }

    /**
     * Toggle show in header status
     */
    public function toggleHeader(Request $request, string $id): JsonResponse|InertiaResponse
    {
        try {
            $file = $this->downloadableFileService->toggleShowInHeader($id);

            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Header durumu başarıyla güncellendi',
                    'data' => $file
                ]);
            }

            // WEB isteği ise redirect yap
            return redirect()->route('downloadable-files.index')
                ->with('success', 'Header durumu başarıyla güncellendi');

        } catch (ModelNotFoundException $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 404);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Dosya bulunamadı']);

        } catch (\Exception $e) {
            // API isteği ise JSON döndür
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Header durumu güncellenirken bir hata oluştu'
                ], 500);
            }

            // WEB isteği ise back yap
            return redirect()->back()
                ->withErrors(['general' => 'Header durumu güncellenirken bir hata oluştu']);
        }
    }

    /**
     * Get file statistics
     */
    public function stats(): JsonResponse
    {
        $stats = $this->downloadableFileService->getFileStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Search files
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->string('q')->trim()->value();
        $limit = $request->integer('limit', 10);

        if (empty($query)) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $files = $this->downloadableFileService->search($query, $limit);

        return response()->json([
            'success' => true,
            'data' => $files
        ]);
    }

    /**
     * Get most downloaded files
     */
    public function mostDownloaded(Request $request): JsonResponse
    {
        $limit = $request->integer('limit', 10);
        $files = $this->downloadableFileService->getMostDownloaded($limit);

        return response()->json([
            'success' => true,
            'data' => $files
        ]);
    }

    /**
     * Get recent files
     */
    public function recent(Request $request): JsonResponse
    {
        $limit = $request->integer('limit', 10);
        $files = $this->downloadableFileService->getRecentFiles($limit);

        return response()->json([
            'success' => true,
            'data' => $files
        ]);
    }
}
