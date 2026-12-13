<?php

namespace Modules\Frontend\Repositories;

use App\Abstracts\EntityRepository;
use Exception;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\UploadedFile;
use Modules\Frontend\Models\Award;
use Symfony\Component\HttpFoundation\Response;

class AwardRepository extends EntityRepository
{
    public string $table = Award::TABLE_NAME;

    protected array $fillableColumns = [
        'institute_id',
        'branch_id',
        'category',
        'name',
        'subtitle',
        'photo',
        'description',
        'period_label',
        'sort_order',
        'status',
        'created_at',
        'updated_at',
    ];

    public function getAll(array $filterData = []): Paginator
    {
        $filter = $this->getFilterData($filterData);
        $query = $this->getQuery()->select('*');

        if (! $filter['with_deleted']) {
            $query->whereNull("{$this->table}.deleted_at");
        }

        if (! empty($filter['category'])) {
            $query->where("{$this->table}.category", $filter['category']);
        }

        if (isset($filter['search']) && strlen($filter['search']) > 0) {
            $query = $this->filterSearchQuery($query, $filter['search']);
        }

        return $query
            ->orderBy('sort_order')
            ->orderBy($filter['orderBy'], $filter['order'])
            ->paginate($filter['perPage']);
    }

    protected function getFilterData(array $filterData = []): array
    {
        $defaultArgs = [
            'perPage' => 10,
            'search' => '',
            'category' => '',
            'orderBy' => 'id',
            'order' => 'asc',
            'with_deleted' => false,
        ];

        return array_merge($defaultArgs, $filterData);
    }

    protected function filterSearchQuery(Builder|EloquentBuilder $query, string $searchedText): Builder|EloquentBuilder
    {
        $searchable = "%$searchedText%";

        return $query->where("{$this->table}.name", 'LIKE', $searchable)
            ->orWhere("{$this->table}.subtitle", 'LIKE', $searchable)
            ->orWhere("{$this->table}.category", 'LIKE', $searchable);
    }

    /**
     * @throws Exception
     */
    public function getByColumn(string $columnName, $columnValue, array $selects = ['*']): ?object
    {
        $user = $this->getQuery()->select('*')->where($columnName, $columnValue)->first();

        if (empty($user)) {
            throw new Exception(
                $this->getExceptionMessage(static::MESSAGE_ITEM_DOES_NOT_EXIST_MESSAGE),
                Response::HTTP_NOT_FOUND
            );
        }

        return $user;
    }

    public function getCount(array $filterData = []): int
    {
        $filter = $this->getFilterData($filterData);
        $query = $this->getQuery();

        if (! $filter['with_deleted']) {
            $query->whereNull("{$this->table}.deleted_at");
        }

        return $query->count();
    }

    /**
     * @throws Exception
     */
    public function create(array $data): object
    {
        try {
            $data = $this->prepareForDB($data);
            $userId = $this->getQuery()->insertGetId($data);

            return Award::find($userId);
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @throws Exception
     */
    public function prepareForDB(array $data, ?object $item = null): array
    {
        $data = parent::prepareForDB($data, $item);

        if (empty($item)) {
            $data['created_at'] = now();
            $data['institute_id'] = $this->getCurrentInstituteId();
            $data['branch_id'] = $this->getCurrentBranchId();

            if (! empty($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $data['photo'] = fileUploader('awards/', 'png', $data['photo']);
            }
        } else {
            if (! empty($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $data['photo'] = fileUploader('awards/', 'png', $data['photo'], $item->photo);
            } elseif (array_key_exists('photo', $data) && empty($data['photo'])) {
                unset($data['photo']);
            }
            $data['updated_at'] = now();
        }

        // Normalize form values
        $data['status'] = isset($data['status']) ? (int) (bool) $data['status'] : 1;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    /**
     * @throws Exception
     */
    public function update(int $id, array $data): ?object
    {
        try {
            $user = Award::find($id);
            $data = $this->prepareForDB($data, $user);
            parent::update($id, $data);

            return $this->getById($id);
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    protected function getExceptionMessages(): array
    {
        $exceptionMessages = parent::getExceptionMessages();

        $userExceptionMessages = [
            static::MESSAGE_ITEM_DOES_NOT_EXIST_MESSAGE => 'Award does not exist.',
            static::MESSAGE_ITEM_COULD_NOT_BE_DELETED => 'Award could not be deleted.',
        ];

        return array_merge($exceptionMessages, $userExceptionMessages);
    }
}
