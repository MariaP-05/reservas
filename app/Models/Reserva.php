<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Reserva extends Model
{
    use SoftDeletes;

    
    protected $dates = ['deleted_at'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [ 'id_cabania', 'id_cliente', 'id_forma_pago','ctabancaria', 'id_estado_reserva',
    'fecha_desde' , 'fecha_hasta' , 'hora_ingreso', 'hora_egreso' ,'moneda','fecha_reserva',
      'cantidad_personas', 'senia',  'descuento', 'observaciones' , 'valor','recargo', 'motivos_recargos' ,
      'id_prestador'];
      
    protected $table = 'reservas';


    public function Forma_pago()
    {
        return $this->belongsTo('App\Models\Forma_pago', 'id_forma_pago');
    }

     public function Prestador()
    {
        return $this->belongsTo('App\Models\Prestador', 'id_prestador');
    }
    public function Cliente()
    {
        return $this->belongsTo('App\Models\Cliente', 'id_cliente');
    }
    
    public function Cabania()
    {
        return $this->belongsTo('App\Models\Cabania', 'id_cabania');
    }

    public function Estado_reserva()
    {
        return $this->belongsTo('App\Models\Estado_reserva', 'id_estado_reserva');
    }

    public function Comprobante()
    {
        return $this->hasMany('App\Models\Comprobante', 'id_reserva');
    }

    public function setFechaDesdeAttribute($value)
    {
        if(trim($value) !== '')
        {
            $p = new Carbon($value);
            $p = $p->format('Y-m-d');
        }
        else
        {
            $p = null;
        }
        $this->attributes['fecha_desde']=$p;
    }
    public function getFechaDesdeAttribute($value)
    {
        $value = $value !== null ? new Carbon($value) : null;
        $value = $value !== null ? $value->format('d-m-Y') : null;
      
        return $value;
    }

    public function setFechaHastaAttribute($value)
    {
        if(trim($value) !== '')
        {
            $p = new Carbon($value);
            $p = $p->format('Y-m-d');
        }
        else
        {
            $p = null;
        }
        $this->attributes['fecha_hasta']=$p;
    }

    public function getFechaHastaAttribute($value)
    {
        $value = $value !== null ? new Carbon($value) : null;
        $value = $value !== null ? $value->format('d-m-Y') : null;
      
        return $value;
    }

     public function setFechaReservaAttribute($value)
    {
        if(trim($value) !== '')
        {
            $p = new Carbon($value);
            $p = $p->format('Y-m-d');
        }
        else
        {
            $p = null;
        }
        $this->attributes['fecha_reserva']=$p;
    }

    public function getFechaReservaAttribute($value)
    {
        $value = $value !== null ? new Carbon($value) : null;
        $value = $value !== null ? $value->format('d-m-Y') : null;
      
        return $value;
    }
    
    public static function search(Request $request, $fecha_desde, $fecha_hasta) 
    {
        $query = Reserva::query(); 


         if (isset($request->id_cliente)){
            $query= $query->where('id_cliente', '=' , $request->id_cliente); 
        }


        if (isset($request->id_estado_reserva)){
            $query= $query->where('id_estado_reserva', '=' , $request->id_estado_reserva); 
        }
 
        // if (isset($request->fec_desde)) {
            $query = $query ->where(function ($query) use ($request, $fecha_desde, $fecha_hasta) {
                $query->where('fecha_desde', '>=',$fecha_desde)

                ->orWhere('fecha_hasta','>=', $fecha_desde)
                ->where('fecha_hasta', '<=', $fecha_hasta);
            });         
     //   }
//if (isset($request->fec_hasta)) {
            $query = $query ->where(function ($query) use ($request, $fecha_desde, $fecha_hasta) {
                $query->where('fecha_hasta', '<=', $fecha_hasta)
                
                   ->orWhere('fecha_desde', '<=', $fecha_hasta) 
                ->where('fecha_hasta','>=', $fecha_desde);
            });
          //  $query = $query->whereIn('pedidos_ioma.id_prestador', $request->prestador);
       // }
        
        return $query;
    } 
    public function isPagada( )
     {
        $movimiento = Movimiento::where('observaciones', 'Pago de reserva N° '.$this->id)->first();
         
        if (isset($movimiento->estado)) { // 2 es el id del estado "Pagada"
            return false;
        }
        return true; 
   
    }

     public function isSeñada( )
     {
       $movimiento = Movimiento::where('observaciones', 'Pago de reserva N° ' . $this->id)
           ->orWhere('observaciones', 'Seña de reserva N° ' . $this->id)
           ->first();
           
        if (!isset($movimiento->estado) && $this->senia > 0) { // 2 es el id del estado "Pagada"
            return true;
        }
        return false; 
   
    }

     public static function countFiles($id)
    {
        $reserva = Reserva::find($id);
        $i = count($reserva->Comprobante);
        return $i;
        
    }

     public function canFacturar()
     {
        if(($this->id_estado_reserva == 2 || ($this->id_estado_reserva == 5 && $this->senia > 0)) && $this->valor > 0)
            {
                
                return true; 
            }
            else
            {
                return false; 
            }          
   
    }

    public function canFacturarOld()
     {
        if($this->id_estado_reserva !== 6 && $this->id_estado_reserva !== 3)
            {
                
                return true; 
            }
            else
            {
                return false; 
            }          
   
    }
}
