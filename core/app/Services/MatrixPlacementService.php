<?php

namespace App\Services;

use App\Models\User;
use App\Models\Matrix;
use App\Models\MatrixStage;
use App\Models\UserStageProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use SplQueue;

class MatrixPlacementService
{   
   
    
    protected function determinePosition(?Matrix $parent)
    {
        if (!$parent) {
            return null; // Root node
        }

        // Check which positions are already taken
        $leftTaken = $parent->leftChild() !== null;
        $rightTaken = $parent->rightChild() !== null;
        
        if (!$leftTaken) {
            return 'left';
        }
        
        if (!$rightTaken) {
            return 'right';
        }
        
        // This shouldn't happen if findAvailableParent works correctly
        throw new \Exception('No available positions under this parent');
    } 
 
   public function getUplineTree(User $user, int $stageLevel)
    {
        $upline = collect();
        // Get the starting matrix with stage filtering
        $currentMatrix = Matrix::where('user_id', $user->id)
            ->whereHas('stage', function($query) use ($stageLevel) {
                $query->where('level', $stageLevel);
            })
            ->first();

        if (!$currentMatrix) {
            return $upline;
        }
   
        ///////////////////
        while ($currentMatrix) {

            $parentMatrixes = $currentMatrix->parentMatric();
            if (!$parentMatrixes) {
                break;
            } 
            $upline->push($parentMatrixes);
            if(!$parentMatrixes->parent_id){
                break;
            }
            // Move up to parent
            $currentMatrix = $parentMatrixes;   
        }
        
        return $upline;
        
    }

    
    protected function isPositionAvailable(Matrix $parent, string $position): bool
    {
        return $position == 'left' 
            ? is_null($parent->left_id) 
            : is_null($parent->right_id);
    }
    
    
    

   

    /**
     * Add children to the BFS queue
     */

    protected function enqueueChildren1(Matrix $matrix, SplQueue $queue, array &$visited): void
    {
        //$queue->enqueue($matrix);
        foreach (['left', 'right'] as $position) {
            if($matrix->{$position} > 0){
                $userId = $matrix->{$position};
                //dd($userId);
                if ($userId > 0 ) {
                    $childMatrix = Matrix::where('user_id', $userId)
                        ->first();
                        //dd($childMatrix);

                    if ($childMatrix){
                        if (!isset($visited[$childMatrix->id])) {
                            $visited[$childMatrix->id] = true;
                            $queue->enqueue($childMatrix);
                        }
                    }

                    
                }
            }

        }

        //dd($queue);
    }

   

    protected function enqueueChildren(Matrix $matrix, SplQueue $queue, array &$visited): void
    {
         $queue->enqueue($matrix);
        foreach (['left', 'right'] as $position) {
            $userId = $matrix->{$position};
            //dd($userId);
            if ($userId) {
                $childMatrix = Matrix::where('user_id', $userId)
                    ->where('stage_id', $matrix->stage_id)
                    ->with('stage')
                    ->first();
                    //dd($childMatrix);

                if ($childMatrix && !isset($visited[$childMatrix->id])) {
                    $visited[$childMatrix->id] = true;
                    $queue->enqueue($childMatrix);
                }
            }

        }
    }

    // calculate total downline
    public function calculateTotalDownline(Matrix $matrices)
    {   
        $stage_id = $matrices->stage_id;
        //dd($stage_id);
        $eligible = 0;
        $queue = new SplQueue();
        
        $count = 0;
       $us = $visited = [];
        $queue->enqueue($matrices);
        $this->enqueueChildren1($matrices, $queue, $visited);
       
        // Process the queue
        while (!$queue->isEmpty()) {
            $currentMatrix = $queue->dequeue();
             $us[] =$currentMatrix->user_id;
           
            if($queue->isEmpty())
                break;
            $this->enqueueChildren1($currentMatrix, $queue, $visited);  
            if ($count == 87) {
              break;
            }
            $count++;    
        } 
        
        return $count;
        //return $currentMatrix;
    }


    // calculate total downline
    public function listTotalDownline(Matrix $matrices)
    {   
        $eligible = 0;
        $queue = new SplQueue();
        $downliners = collect();

        
        $count = 0;
        $us = $visited = [];
        $queue->enqueue($matrices);
        $this->enqueueChildren1($matrices, $queue, $visited);
       
        // Process the queue
        while (!$queue->isEmpty()) {

            $currentMatrix = $queue->dequeue();
            $downliners->push($currentMatrix->user_id);
             $us[] =$currentMatrix->user_id;
           
            if($queue->isEmpty())
                break;
            $this->enqueueChildren1($currentMatrix, $queue, $visited);  

           if ($count == 3000) {
                
              break;
            }
            $count++;
             
        } 
        
        return $downliners;
        //return $currentMatrix;
    }

    /**
     * Attempt to reconnect a single downline member
     */
   
    protected function hasAvailableSlot(Matrix $matrix): bool
    {
        return $matrix->left == 0 || $matrix->right == 0;
    }


}