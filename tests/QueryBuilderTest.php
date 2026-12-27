<?php

declare(strict_types=1);

namespace Supabase\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Supabase\Client;
use Supabase\Query;
use Supabase\QueryBuilder;

final class QueryBuilderTest extends TestCase
{
    public function test_it_builds_a_select_query(): void
    {
        $builder = $this->builder()->select('id', 'profile.name');

        self::assertSame(
            'id,profile.name',
            $this->privateProperty($builder, 'params')['select']
        );
    }

    public function test_select_returns_to_all_columns_when_no_columns_are_given(): void
    {
        $builder = $this->builder()->select();

        self::assertSame('*', $this->privateProperty($builder, 'params')['select']);
    }

    public function test_insert_configures_post_request_and_representation_preference(): void
    {
        $builder = $this->builder()->insert(['name' => 'Ada']);

        self::assertSame('POST', $this->privateProperty($builder, 'method'));
        self::assertSame(['name' => 'Ada'], $this->privateProperty($builder, 'body'));
        self::assertSame(['return=representation'], $this->privateProperty($builder, 'prefer'));
    }

    public function test_update_configures_patch_request_and_representation_preference(): void
    {
        $builder = $this->builder()->update(['name' => 'Grace']);

        self::assertSame('PATCH', $this->privateProperty($builder, 'method'));
        self::assertSame(['name' => 'Grace'], $this->privateProperty($builder, 'body'));
        self::assertSame(['return=representation'], $this->privateProperty($builder, 'prefer'));
    }

    public function test_delete_configures_delete_request_and_representation_preference(): void
    {
        $builder = $this->builder()->delete();

        self::assertSame('DELETE', $this->privateProperty($builder, 'method'));
        self::assertSame(['return=representation'], $this->privateProperty($builder, 'prefer'));
    }

    public function test_it_formats_scalar_and_null_filters(): void
    {
        $builder = $this->builder()
            ->eq(['active' => true])
            ->neq(['deleted_at' => null])
            ->gt(['age' => 18])
            ->gte(['score' => 10.5])
            ->lt(['rank' => 100])
            ->lte(['name' => 'Ada']);

        $params = $this->privateProperty($builder, 'params');

        self::assertSame('eq.true', $params['active']);
        self::assertSame('neq.null', $params['deleted_at']);
        self::assertSame('gt.18', $params['age']);
        self::assertSame('gte.10.5', $params['score']);
        self::assertSame('lt.100', $params['rank']);
        self::assertSame('lte.Ada', $params['name']);
    }

    public function test_it_accepts_limit_and_offset_zero(): void
    {
        $builder = $this->builder()->limit(0)->offset(0);
        $params = $this->privateProperty($builder, 'params');

        self::assertSame('0', $params['limit']);
        self::assertSame('0', $params['offset']);
    }

    public function test_it_rejects_negative_offset(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->offset(-1);
    }

    public function test_it_normalizes_order_direction(): void
    {
        $builder = $this->builder()->order('created_at', 'DESC');

        self::assertSame(
            'created_at.desc',
            $this->privateProperty($builder, 'params')['order']
        );
    }

    public function test_it_rejects_invalid_order_columns(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->order('created-at');
    }

    public function test_it_rejects_invalid_filter_columns(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->eq(['id;drop' => 1]);
    }

    public function test_it_marks_single_result_requests(): void
    {
        $builder = $this->builder();

        $query = $this->privateProperty($builder, 'query');
        $table = $this->privateProperty($builder, 'table');
        $params = $this->privateProperty($builder, 'params');

        self::assertInstanceOf(QueryBuilder::class, $builder);
        self::assertSame([], $this->privateProperty($builder, 'prefer'));
        self::assertSame('users', $table);
        self::assertSame('*', $params['select']);
        self::assertInstanceOf(Query::class, $query);
    }

    public function test_it_rejects_invalid_selected_columns(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->select('id;drop table users');
    }

    public function test_it_rejects_negative_limits(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->limit(-1);
    }

    public function test_it_rejects_invalid_order_directions(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->order('id', 'sideways');
    }

    public function test_it_rejects_non_scalar_filter_values(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->eq(['id' => ['1']]);
    }

    private function builder(): QueryBuilder
    {
        return (new Client('https://example.com', 'key'))->table('users');
    }

    private function privateProperty(object $object, string $property): mixed
    {
        $reflection = new \ReflectionClass($object);

        return $reflection->getProperty($property)->getValue($object);
    }
}
