<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'html_template',
        'css_style',
        'js_code',
        'custom_template',
        'custom_template_enabled',
        'game_images',
        'category',
        'game_type',
        'grade_level',
        'is_active',
        'order',
        'template_id',
        'teacher_id',
        'template_config'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'custom_template_enabled' => 'boolean',
        'template_config' => 'array'
    ];

    /**
     * Relasi ke questions
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Relasi ke game sessions
     */
    public function sessions()
    {
        return $this->hasMany(GameSession::class);
    }

    /**
     * Relasi ke template
     */
    public function template()
    {
        return $this->belongsTo(GameTemplate::class, 'template_id');
    }

    /**
     * Relasi ke guru yang membuat game
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /**
     * Get active questions only
     */
    public function activeQuestions()
    {
        return $this->hasMany(Question::class)->where('is_active', true);
    }

    /**
     * Check if game is a language game (can be played by all grades)
     */
    public function isLanguageGame()
    {
        return $this->game_type === 'language';
    }

    /**
     * Check if game is a custom game (grade-specific)
     */
    public function isCustomGame()
    {
        return $this->game_type === 'custom';
    }

    /**
     * Check if student can play this game based on their grade
     */
    public function canBePlayedByGrade($studentGrade)
    {
        // Language games can be played by all grades
        if ($this->isLanguageGame()) {
            return true;
        }

        // Custom games are grade-specific
        if ($this->isCustomGame() && $this->grade_level) {
            return $this->grade_level === $studentGrade;
        }

        return true;
    }

    /**
     * Scope untuk filter game berdasarkan tipe
     */
    public function scopeLanguageGames($query)
    {
        return $query->where('game_type', 'language');
    }

    public function scopeCustomGames($query)
    {
        return $query->where('game_type', 'custom');
    }

    /**
     * Scope untuk filter game berdasarkan kelas
     */
    public function scopeForGrade($query, $grade)
    {
        return $query->where(function($q) use ($grade) {
            $q->where('game_type', 'language')
              ->orWhere(function($q2) use ($grade) {
                  $q2->where('game_type', 'custom')
                     ->where('grade_level', $grade);
              });
        });
    }
}
