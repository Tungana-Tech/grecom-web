<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Illuminate\Support\Str;

class Clients extends Controller
{

    public function view_clients(Request $request)
    {
        $title = 'Clients - Nyuki Tech Digital Platform';

        $clients = DB::table('users')->where('role', 8);

        if ($request->filled('search')) {
            $s = $request->search;
            $clients->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $clients->where('active', $request->status);
        }

        $total  = (clone $clients)->count();
        $active = (clone $clients)->where('active', 1)->count();
        $inactive = $total - $active;
        $clients = $clients->orderBy('created', 'desc')->paginate(25)->withQueryString();

        return view('dashboard.clients', compact('title', 'clients', 'total', 'active', 'inactive'));
    }

    public function new_client(Request $request)
    {
        $title = 'Add Client - Nyuki Tech Digital Platform';
        return view('dashboard.new-client', compact('title'));
    }

    public function save_client(Request $request)
    {
        try {
            $check_phone = DB::table('users')->where('phone', $request->phone)->first();
            if ($check_phone) {
                return json_encode(['status' => 'failed', 'message' => __('Phone number already exists!')]);
            }

            if (!empty($request->email)) {
                $check_email = DB::table('users')->where('email', $request->email)->first();
                if ($check_email) {
                    return json_encode(['status' => 'failed', 'message' => __('Email already exists!')]);
                }
            }

            DB::table('users')->insert([
                'name'        => $request->name,
                'phone'       => $request->phone,
                'email'       => !empty($request->email) ? $request->email : null,
                'gender'      => !empty($request->gender) ? $request->gender : null,
                'dob'         => !empty($request->dob) ? $request->dob : null,
                'national_id' => !empty($request->national_id) ? $request->national_id : null,
                'address'     => !empty($request->address) ? $request->address : null,
                'role'        => 8,
                'active'      => 1,
                'user_hash'   => md5($request->phone . now()),
                'password'    => bcrypt(!empty($request->password) ? $request->password : $request->phone),
            ]);

            return json_encode(['status' => 'success', 'message' => __('Client added successfully')]);

        } catch (\Exception $e) {
            return json_encode(['status' => 'failed', 'message' => $e->getMessage()]);
        }
    }

    public function delete_client(Request $request)
    {
        try {
            DB::table('users')->where('id', $request->id)->where('role', 8)->delete();
            return json_encode(['status' => 'success', 'message' => __('Client deleted')]);
        } catch (\Exception $e) {
            return json_encode(['status' => 'failed', 'message' => $e->getMessage()]);
        }
    }

    public function toggle_client_status(Request $request)
    {
        try {
            $client = DB::table('users')->where('id', $request->id)->where('role', 8)->first();
            if (!$client) {
                return json_encode(['status' => 'failed', 'message' => 'Client not found']);
            }
            $new_status = $client->active == 1 ? 0 : 1;
            DB::table('users')->where('id', $request->id)->update(['active' => $new_status]);
            return json_encode(['status' => 'success', 'active' => $new_status]);
        } catch (\Exception $e) {
            return json_encode(['status' => 'failed', 'message' => $e->getMessage()]);
        }
    }

    public function download_client_template()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="client_upload_template.csv"',
        ];

        $callback = function () {
            $f = fopen('php://output', 'w');
            // Column headers — name & phone are required, rest optional
            fputcsv($f, ['name *', 'phone *', 'email', 'gender', 'dob (YYYY-MM-DD)', 'national_id', 'address', 'password']);
            // Sample row
            fputcsv($f, ['Jean Kabila', '+243812345678', 'jean@example.com', 'Male', '1985-06-20', 'A1234567', '12 Av. Victoire, Kinshasa', '']);
            fclose($f);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bulk_upload_clients(Request $request)
    {
        try {
            if (!$request->hasFile('csv_file')) {
                return json_encode(['status' => 'failed', 'message' => 'No file uploaded']);
            }

            $file   = $request->file('csv_file');
            $handle = fopen($file->getPathname(), 'r');

            // Skip header row
            fgetcsv($handle);

            $created  = 0;
            $skipped  = 0;
            $errors   = [];
            $row_num  = 1;

            DB::beginTransaction();

            while (($row = fgetcsv($handle)) !== false) {
                $row_num++;

                $name    = isset($row[0]) ? trim($row[0]) : '';
                $phone   = isset($row[1]) ? trim($row[1]) : '';

                if ($name === '' || $phone === '') {
                    $errors[] = "Row $row_num: name and phone are required — skipped";
                    $skipped++;
                    continue;
                }

                $email    = isset($row[2]) && trim($row[2]) !== '' ? trim($row[2]) : null;
                $gender   = isset($row[3]) && trim($row[3]) !== '' ? trim($row[3]) : null;
                $dob      = isset($row[4]) && trim($row[4]) !== '' ? trim($row[4]) : null;
                $nat_id   = isset($row[5]) && trim($row[5]) !== '' ? trim($row[5]) : null;
                $address  = isset($row[6]) && trim($row[6]) !== '' ? trim($row[6]) : null;
                $password = isset($row[7]) && trim($row[7]) !== '' ? trim($row[7]) : $phone;

                if (DB::table('users')->where('phone', $phone)->exists()) {
                    $errors[] = "Row $row_num ($name): phone already exists — skipped";
                    $skipped++;
                    continue;
                }

                if ($email && DB::table('users')->where('email', $email)->exists()) {
                    $errors[] = "Row $row_num ($name): email already exists — skipped";
                    $skipped++;
                    continue;
                }

                try {
                    DB::table('users')->insert([
                        'name'        => $name,
                        'phone'       => $phone,
                        'email'       => $email,
                        'gender'      => $gender,
                        'dob'         => $dob,
                        'national_id' => $nat_id,
                        'address'     => $address,
                        'role'        => 8,
                        'active'      => 1,
                        'user_hash'   => md5($phone . now() . Str::random(4)),
                        'password'    => bcrypt($password),
                    ]);
                    $created++;
                } catch (\Exception $e) {
                    $errors[] = "Row $row_num ($name): " . $e->getMessage();
                    $skipped++;
                }
            }

            fclose($handle);
            DB::commit();

            return json_encode([
                'status'  => 'success',
                'created' => $created,
                'skipped' => $skipped,
                'errors'  => array_slice($errors, 0, 20),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return json_encode(['status' => 'failed', 'message' => $e->getMessage()]);
        }
    }
}
