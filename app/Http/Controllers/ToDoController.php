<?php

namespace App\Http\Controllers;

use App\Models\Prefecture;
use App\Models\Trip;
use App\Models\TripTodo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{
    /**
     * ToDoを作成する
     */
    public function store(Request $request, Prefecture $prefecture, Trip $trip)
    {
        $count = $trip->tripTodos()->count();

        if ($count >= 10) {
            return back()->with('error', 'Todoは最大10件まで登録できます。');
        }

        TripTodo::create([
            'trip_id' => $trip->id,
            'body' => $request->input('body'),
        ]);

        return redirect()
            ->route('trip.show', [
                'prefecture' => $prefecture->id,
                'trip' => $trip->id,
            ])
            ->with('message', 'Todoを作成しました📚');
    }

    /**
     * ToDoを更新する
     */
    public function update(Request $request, Prefecture $prefecture, Trip $trip, TripTodo $todo)
    {
        $request->validate([
            'body' => ['required', 'string', 'max:255'],
        ]);

        $todo = TripTodo::where('trip_id', $trip->id)
            ->findOrFail($todo->id);

        $todo->update([
            'body' => $request->input('body'),
        ]);

        return redirect()
            ->route('trip.show', [
                'prefecture' => $prefecture->id,
                'trip' => $trip->id,
            ])
            ->with('message', 'Todoを更新しました📚');
    }

    /**
     * ToDoを削除する
     */
    public function destroy(Prefecture $prefecture, Trip $trip, TripTodo $todo)
    {
        $todo = TripTodo::where('trip_id', $trip->id)
            ->findOrFail($todo->id);

        $todo->delete();

        return redirect()
            ->route('trip.show', [
                'prefecture' => $prefecture->id,
                'trip' => $trip->id,
            ])
            ->with('message', 'Todoを削除しました📚');
    }

    /**
     * ToDoの完了・未完了を切り替える
     */
    public function done(Prefecture $prefecture, Trip $trip, TripTodo $todo)
    {
        $todo->update([
            'isdone' => ! $todo->isdone,
        ]);

        return back();
    }
}
