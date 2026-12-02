<div class="form-grid">
    <div class="field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $courier->name) }}" required>
        @error('name')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $courier->phone) }}" required>
        @error('phone')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $courier->email) }}">
        @error('email')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="identity_number">Identity Number (16 digits)</label>
        <input type="text" id="identity_number" name="identity_number" value="{{ old('identity_number', $courier->identity_number) }}" required>
        @error('identity_number')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="vehicle_type">Vehicle Type</label>
        <select id="vehicle_type" name="vehicle_type" required>
            @foreach (\App\Models\Courier::VEHICLE_TYPES as $type)
                <option value="{{ $type }}" @selected(old('vehicle_type', $courier->vehicle_type) === $type)>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>
        @error('vehicle_type')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="vehicle_plate">Vehicle Plate</label>
        <input type="text" id="vehicle_plate" name="vehicle_plate" value="{{ old('vehicle_plate', $courier->vehicle_plate) }}">
        @error('vehicle_plate')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="level">Level (1–5)</label>
        <select id="level" name="level" required>
            @for ($lvl = \App\Models\Courier::LEVEL_MIN; $lvl <= \App\Models\Courier::LEVEL_MAX; $lvl++)
                <option value="{{ $lvl }}" @selected((int) old('level', $courier->level) === $lvl)>
                    Level {{ $lvl }}
                </option>
            @endfor
        </select>
        @error('level')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (\App\Models\Courier::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $courier->status) === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status')<span class="error-text">{{ $message }}</span>@enderror
    </div>

    <div class="field full">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3" required>{{ old('address', $courier->address) }}</textarea>
        @error('address')<span class="error-text">{{ $message }}</span>@enderror
    </div>
</div>
