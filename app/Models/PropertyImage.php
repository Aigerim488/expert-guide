class PropertyImage extends Model
{
    protected $fillable = ['property_id', 'path', 'is_main', 'sort_order'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
