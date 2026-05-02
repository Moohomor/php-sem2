<?php

namespace MyProject\Models;

use MyProject\Services\Db;

abstract class ActiveRecordEntity
{
    protected $id;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function __set(string $name, $value)
    {
        $camelCaseName = $this->underscoreToCamelCase($name);
        $this->$camelCaseName = $value;
    }

    /**
     * @return static[]
     */
    public static function findAll(): array
    {
        $db = Db::getInstance();

        return $db->query(
            'SELECT * FROM `' . static::getTableName() . '`;',
            [],
            static::class
        );
    }

    /**
     * @return static|null
     */
    public static function getById(int $id): ?self
    {
        $db = Db::getInstance();
        $entities = $db->query(
            'SELECT * FROM `' . static::getTableName() . '` WHERE id = :id;',
            [':id' => $id],
            static::class
        );

        return $entities ? $entities[0] : null;
    }

    public function save(): void
    {
        $mappedProperties = $this->mapPropertiesToDbFormat();

        if ($this->id !== null) {
            $this->update($mappedProperties);
            return;
        }

        $this->insert($mappedProperties);
    }

    public function delete(): void
    {
        $db = Db::getInstance();
        $db->query(
            'DELETE FROM `' . static::getTableName() . '` WHERE id = :id',
            [':id' => $this->id],
            static::class
        );

        $this->id = null;
    }

    abstract protected static function getTableName(): string;

    private function update(array $mappedProperties): void
    {
        $columnsToParams = [];
        $paramsToValues = [];
        $index = 1;

        foreach ($mappedProperties as $column => $value) {
            $param = ':param' . $index;
            $columnsToParams[] = $column . ' = ' . $param;
            $paramsToValues[$param] = $value;
            $index++;
        }

        $sql = 'UPDATE `' . static::getTableName() . '` SET '
            . implode(', ', $columnsToParams)
            . ' WHERE id = ' . $this->id;

        $db = Db::getInstance();
        $db->query($sql, $paramsToValues, static::class);
    }

    private function insert(array $mappedProperties): void
    {
        $filteredProperties = array_filter(
            $mappedProperties,
            static fn($value): bool => $value !== null
        );

        $columns = [];
        $paramsNames = [];
        $paramsToValues = [];

        foreach ($filteredProperties as $columnName => $value) {
            $columns[] = '`' . $columnName . '`';
            $paramName = ':' . $columnName;
            $paramsNames[] = $paramName;
            $paramsToValues[$paramName] = $value;
        }

        $sql = 'INSERT INTO `' . static::getTableName() . '` ('
            . implode(', ', $columns)
            . ') VALUES ('
            . implode(', ', $paramsNames)
            . ');';

        $db = Db::getInstance();
        $db->query($sql, $paramsToValues, static::class);
        $this->id = $db->getLastInsertId();
    }

    private function mapPropertiesToDbFormat(): array
    {
        $reflector = new \ReflectionObject($this);
        $properties = $reflector->getProperties();

        $mappedProperties = [];
        foreach ($properties as $property) {
            $propertyName = $property->getName();
            $propertyNameAsUnderscore = $this->camelCaseToUnderscore($propertyName);
            $mappedProperties[$propertyNameAsUnderscore] = $this->$propertyName;
        }

        return $mappedProperties;
    }

    private function underscoreToCamelCase(string $source): string
    {
        return lcfirst(str_replace('_', '', ucwords($source, '_')));
    }

    private function camelCaseToUnderscore(string $source): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $source));
    }
}
