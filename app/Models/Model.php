<?php
/**
 * Temel Model Sınıfı
 * Tüm modeller bu sınıftan türetilir
 */

require_once __DIR__ . '/../Database.php';

abstract class Model {
    protected static string $table;
    protected static string $primaryKey = 'id';
    protected Database $db;
    protected array $attributes = [];
    protected array $fillable = [];
    protected array $hidden = ['password'];
    
    public function __construct(array $attributes = []) {
        $this->db = Database::getInstance();
        $this->fill($attributes);
    }
    
    public function fill(array $attributes): self {
        foreach ($attributes as $key => $value) {
            if (empty($this->fillable) || in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }
    
    public function __get(string $name) {
        return $this->attributes[$name] ?? null;
    }
    
    public function __set(string $name, $value): void {
        $this->attributes[$name] = $value;
    }
    
    public function __isset(string $name): bool {
        return isset($this->attributes[$name]);
    }
    
    public function toArray(): array {
        $data = $this->attributes;
        foreach ($this->hidden as $field) {
            unset($data[$field]);
        }
        return $data;
    }
    
    public static function getTable(): string {
        return static::$table;
    }
    
    public static function find(int $id): ?static {
        $db = Database::getInstance();
        $table = static::$table;
        $primaryKey = static::$primaryKey;
        
        $row = $db->fetch("SELECT * FROM {$table} WHERE {$primaryKey} = ?", [$id]);
        
        if ($row) {
            $instance = new static();
            $instance->attributes = $row;
            return $instance;
        }
        
        return null;
    }
    
    public static function findOrFail(int $id): static {
        $result = static::find($id);
        if (!$result) {
            throw new Exception("Record not found in " . static::$table);
        }
        return $result;
    }
    
    public static function all(string $orderBy = 'id', string $direction = 'ASC'): array {
        $db = Database::getInstance();
        $table = static::$table;
        
        $rows = $db->fetchAll("SELECT * FROM {$table} ORDER BY {$orderBy} {$direction}");
        
        return array_map(function($row) {
            $instance = new static();
            $instance->attributes = $row;
            return $instance;
        }, $rows);
    }
    
    public static function where(string $column, $value, string $operator = '='): array {
        $db = Database::getInstance();
        $table = static::$table;
        
        $rows = $db->fetchAll("SELECT * FROM {$table} WHERE {$column} {$operator} ?", [$value]);
        
        return array_map(function($row) {
            $instance = new static();
            $instance->attributes = $row;
            return $instance;
        }, $rows);
    }
    
    public static function whereMultiple(array $conditions): array {
        $db = Database::getInstance();
        $table = static::$table;
        
        $whereClauses = [];
        $params = [];
        
        foreach ($conditions as $column => $value) {
            if (is_array($value)) {
                $whereClauses[] = "{$column} {$value[0]} ?";
                $params[] = $value[1];
            } else {
                $whereClauses[] = "{$column} = ?";
                $params[] = $value;
            }
        }
        
        $whereString = implode(' AND ', $whereClauses);
        $rows = $db->fetchAll("SELECT * FROM {$table} WHERE {$whereString}", $params);
        
        return array_map(function($row) {
            $instance = new static();
            $instance->attributes = $row;
            return $instance;
        }, $rows);
    }
    
    public static function first(string $column, $value): ?static {
        $results = static::where($column, $value);
        return $results[0] ?? null;
    }
    
    public static function count(array $conditions = []): int {
        $db = Database::getInstance();
        $table = static::$table;
        
        if (empty($conditions)) {
            $result = $db->fetch("SELECT COUNT(*) as count FROM {$table}");
        } else {
            $whereClauses = [];
            $params = [];
            
            foreach ($conditions as $column => $value) {
                $whereClauses[] = "{$column} = ?";
                $params[] = $value;
            }
            
            $whereString = implode(' AND ', $whereClauses);
            $result = $db->fetch("SELECT COUNT(*) as count FROM {$table} WHERE {$whereString}", $params);
        }
        
        return (int) $result['count'];
    }
    
    public function save(): bool {
        if (isset($this->attributes[static::$primaryKey])) {
            return $this->update();
        }
        return $this->insert();
    }
    
    protected function insert(): bool {
        $data = $this->attributes;
        unset($data[static::$primaryKey]);
        
        // Veri temizliği: boş stringler null'a, boolean'lar integera dönüş
        foreach ($data as $key => $value) {
            if ($value === '') {
                $data[$key] = null;
            } elseif (is_bool($value)) {
                $data[$key] = $value ? 1 : 0;
            }
        }
        
        $id = $this->db->insert(static::$table, $data);
        $this->attributes[static::$primaryKey] = $id;
        
        return $id > 0;
    }
    
    protected function update(): bool {
        $data = $this->attributes;
        $id = $data[static::$primaryKey];
        unset($data[static::$primaryKey]);
        
        // Veri temizliği: boş stringler null'a, boolean'lar integera dönüş
        foreach ($data as $key => $value) {
            if ($value === '') {
                $data[$key] = null;
            } elseif (is_bool($value)) {
                $data[$key] = $value ? 1 : 0;
            }
        }
        
        $affected = $this->db->update(static::$table, $data, static::$primaryKey . ' = ?', [$id]);
        
        return $affected > 0;
    }
    
    public function delete(): bool {
        if (!isset($this->attributes[static::$primaryKey])) {
            return false;
        }
        
        $affected = $this->db->delete(
            static::$table,
            static::$primaryKey . ' = ?',
            [$this->attributes[static::$primaryKey]]
        );
        
        return $affected > 0;
    }
    
    public static function create(array $data): static {
        $instance = new static($data);
        $instance->save();
        return $instance;
    }
    
    public static function query(string $sql, array $params = []): array {
        $db = Database::getInstance();
        $rows = $db->fetchAll($sql, $params);
        
        return array_map(function($row) {
            $instance = new static();
            $instance->attributes = $row;
            return $instance;
        }, $rows);
    }
    
    public static function rawQuery(string $sql, array $params = []): array {
        $db = Database::getInstance();
        return $db->fetchAll($sql, $params);
    }
    
    public static function rawQuerySingle(string $sql, array $params = []): ?array {
        $db = Database::getInstance();
        return $db->fetch($sql, $params);
    }
}
