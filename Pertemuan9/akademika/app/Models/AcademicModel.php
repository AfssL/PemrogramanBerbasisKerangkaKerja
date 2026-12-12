<?php
namespace App\Models;
use CodeIgniter\Model;
class AcademicModel extends Model {
 protected $table='courses'; protected $allowedFields=['code','name','credits','semester','lecturer_id','quota','day','slot','room'];
 public const PERIOD='2026/2027 Ganjil';
 public function people($role){return $this->db->table('users u')->select('u.id,u.name,u.email,p.number,p.program,p.cohort,p.advisor_id')->join('people p','p.id=u.id')->where('u.role',$role)->orderBy('u.name')->get()->getResultArray();}
 public function courses(){return $this->db->table('courses c')->select('c.*,u.name as lecturer')->join('users u','u.id=c.lecturer_id')->orderBy('c.code')->get()->getResultArray();}
 public function results($uid,$period=null){$q=$this->db->table('enrollments e')->select('e.*,c.code,c.name,c.credits,c.day,c.slot,c.room')->join('courses c','c.id=e.course_id')->where('e.student_id',$uid);if($period)$q->where('e.period',$period);return $q->orderBy('e.period')->orderBy('c.code')->get()->getResultArray();}
 public static function grade($n){if($n===null)return ['—',null];foreach([[86,'A',4],[76,'AB',3.5],[66,'B',3],[61,'BC',2.5],[56,'C',2],[41,'D',1],[0,'E',0]] as [$min,$letter,$point])if($n >= $min)return [$letter,$point];return ['E',0];}
 public static function gpa($rows){$s=0;$w=0;foreach($rows as $r){if($r['score']===null)continue;$s+=$r['credits'];$w+=$r['credits']*self::grade($r['score'])[1];}return $s?number_format($w/$s,2):'—';}
}
