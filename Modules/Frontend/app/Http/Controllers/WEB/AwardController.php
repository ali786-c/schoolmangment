<?php

namespace Modules\Frontend\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Traits\RequestSanitizerTrait;
use Exception;
use Modules\Frontend\Http\Requests\Award\AwardStoreRequest;
use Modules\Frontend\Http\Requests\Award\AwardUpdateRequest;
use Modules\Frontend\Models\Award;
use Modules\Frontend\Repositories\AwardRepository;

class AwardController extends Controller
{
    use RequestSanitizerTrait;

    public function __construct(
        private AwardRepository $awards
    ) {}

    /**
     * Awards List Page
     */
    public function index()
    {
        try {
            $awards = $this->awards->getAll(request()->all());
            $categories = Award::CATEGORIES;

            return view('frontend::awards.index', compact('awards', 'categories'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Create Page
     */
    public function create()
    {
        $categories = Award::CATEGORIES;

        return view('frontend::awards.create', compact('categories'));
    }

    /**
     * Store Award
     */
    public function store(AwardStoreRequest $request)
    {
        try {
            $this->awards->create($request->all());

            return redirect()
                ->route('awards.index')
                ->with('success', 'Award created successfully');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Edit Page
     */
    public function edit(int $id)
    {
        try {
            $award = $this->awards->getById($id);
            $categories = Award::CATEGORIES;

            return view('frontend::awards.edit', compact('award', 'id', 'categories'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update Award
     */
    public function update(AwardUpdateRequest $request, int $id)
    {
        try {
            $this->awards->update(
                $id,
                $this->getUpdateRequest($request)
            );

            return redirect()
                ->route('awards.index')
                ->with('success', 'Award updated successfully');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete Award
     */
    public function destroy(int $id)
    {
        try {
            $award = $this->awards->getById($id);

            if (! $award) {
                return back()->with('error', 'Award Not Found');
            }

            $this->awards->delete($id);

            return redirect()
                ->route('awards.index')
                ->with('success', 'Award deleted successfully');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
