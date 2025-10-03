@php $editing = isset($order) @endphp

<div class="row text-right">
    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.number
                name="cost"
                label="التكلفة"
                :value="old('cost', ($editing ? $order->cost : ''))"
                step="0.01"
                placeholder="التكلفة"
                class="form-control rounded shadow-sm"
            ></x-inputs.number>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.text
                name="location"
                label="الموقع"
                :value="old('location', ($editing ? $order->location : ''))"
                placeholder="الموقع"
                class="form-control rounded shadow-sm"
            ></x-inputs.text>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="status" label="الحالة" class="form-control rounded shadow-sm">
                @php $selected = old('status', ($editing ? $order->status : '')) @endphp
                <option value="pending" {{ $selected == 'pending' ? 'selected' : '' }}>معلق</option>
                <option value="canceled" {{ $selected == 'canceled' ? 'selected' : '' }}>ملغى</option>
                <option value="accepted" {{ $selected == 'accepted' ? 'selected' : '' }}>مقبول</option>
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="agreement" label="الاتفاق" class="form-control rounded shadow-sm">
                @php $selected = old('agreement', ($editing ? $order->agreement : 'pending')) @endphp
                <option value="no" {{ $selected == 'no' ? 'selected' : '' }}>لا</option>
                <option value="yes" {{ $selected == 'yes' ? 'selected' : '' }}>نعم</option>
                <option value="pending" {{ $selected == 'pending' ? 'selected' : '' }}>معلق</option>
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.text
                name="number"
                label="الرقم"
                :value="old('number', ($editing ? $order->number : ''))"
                placeholder="الرقم"
                required
                class="form-control rounded shadow-sm"
            ></x-inputs.text>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="user_id" label="المستخدم" class="form-control rounded shadow-sm">
                @php $selected = old('user_id', ($editing ? $order->user_id : '')) @endphp
                <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار المستخدم</option>
                @foreach($users as $value => $label)
                    <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </x-inputs.select>
        </x-inputs.group>
    </div>

      <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.text
                name="area"
                label="مساحة"
                :value="old('area', ($editing ? $order->area : ''))"
                placeholder="مساحة"
                class="form-control rounded shadow-sm"
            ></x-inputs.text>
        </x-inputs.group>
    </div>

    <!--<div class="col-sm-12">-->
    <!--    <x-inputs.group>-->
    <!--        <x-inputs.select name="areaspace_id" label="مساحة البناء" class="form-control rounded shadow-sm">-->
    <!--            @php $selected = old('areaspace_id', ($editing ? $order->areaspace_id : '')) @endphp-->
    <!--            <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار مساحة البناء</option>-->
    <!--            @foreach($areaspaces as $value => $label)-->
    <!--                <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>-->
    <!--            @endforeach-->
    <!--        </x-inputs.select>-->
    <!--    </x-inputs.group>-->
    <!--</div>-->

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="build_id" label=" الية البناء" class="form-control rounded shadow-sm">
                @php $selected = old('build_id', ($editing ? $order->build_id : '')) @endphp
                <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار  الية البناء</option>
                @foreach($builds as $value => $label)
                    <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="buildtype_id" label="نوع البناء" class="form-control rounded shadow-sm">
                @php $selected = old('buildtype_id', ($editing ? $order->buildtype_id : '')) @endphp
                <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار نوع البناء</option>
                @foreach($buildtypes as $value => $label)
                    <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="design_id" label="التصميم" class="form-control rounded shadow-sm">
                @php $selected = old('design_id', ($editing ? $order->design_id : '')) @endphp
                <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار التصميم</option>
                @foreach($designs as $value => $label)
                    <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="sketch_id" label="المخطط" class="form-control rounded shadow-sm">
                @php $selected = old('sketch_id', ($editing ? $order->sketch_id : '')) @endphp
                <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار المخطط</option>
                @foreach($sketches as $value => $label)
                    <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <div class="col-sm-12">
        <x-inputs.group>
            <x-inputs.select name="preferable_id" label="مخطط او تصميم حسب الرغبة" class="form-control rounded shadow-sm">
                @php $selected = old('preferable_id', ($editing ? $order->preferable_id : '')) @endphp
                <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار  مخطط او تصميم حسب الرغبة</option>
                @foreach($preferables as $value => $label)
                    <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </x-inputs.select>
        </x-inputs.group>
    </div>

    <!--<div class="col-sm-12" dir="rtl">-->
    <!--    <x-inputs.group>-->
    <!--        <div x-data="imageViewer('{{ $editing && $order->landcheckimage ? \Storage::url($order->landcheckimage) : '' }}')">-->
    <!--            <x-inputs.partials.label name="landcheckimage" label="صورة فحص الأرض"></x-inputs.partials.label><br />-->

    <!--            <template x-if="imageUrl">-->
    <!--                <img :src="imageUrl" class="object-cover rounded border border-gray-300 shadow-sm" style="width: 100px; height: 100px;" />-->
    <!--            </template>-->

    <!--            <template x-if="!imageUrl">-->
    <!--                <div class="border rounded border-gray-300 bg-gray-100" style="width: 100px; height: 100px;"></div>-->
    <!--            </template>-->

    <!--            <div class="mt-2">-->
    <!--                <input type="file" name="landcheckimage" id="landcheckimage" @change="fileChosen" class="form-control-file" />-->
    <!--            </div>-->

    <!--            @error('landcheckimage')-->
    <!--            @include('components.inputs.partials.error') @enderror-->
    <!--        </div>-->
    <!--    </x-inputs.group>-->
    <!--</div>-->


    <!--<div class="col-sm-12" dir="rtl">-->
    <!--    <x-inputs.group>-->
    <!--        <div x-data="imageViewer('{{ $editing && $order->electronicimage ? \Storage::url($order->electronicimage) : '' }}')">-->
    <!--            <x-inputs.partials.label name="electronicimage" label="صورة المستند الإلكتروني"></x-inputs.partials.label><br />-->

    <!--            <template x-if="imageUrl">-->
    <!--                <img :src="imageUrl" class="object-cover rounded border border-gray-300 shadow-sm" style="width: 100px; height: 100px;" />-->
    <!--            </template>-->

    <!--            <template x-if="!imageUrl">-->
    <!--                <div class="border rounded border-gray-300 bg-gray-100" style="width: 100px; height: 100px;"></div>-->
    <!--            </template>-->

    <!--            <div class="mt-2">-->
    <!--                <input type="file" name="electronicimage" id="electronicimage" @change="fileChosen" class="form-control-file" />-->
    <!--            </div>-->

    <!--            @error('electronicimage')-->
    <!--            @include('components.inputs.partials.error') @enderror-->
    <!--        </div>-->
    <!--    </x-inputs.group>-->
    <!--</div>-->

    <!--<div class="col-sm-12" dir="rtl">-->
    <!--    <x-inputs.group>-->
    <!--        <div x-data="imageViewer('{{ $editing && $order->nationalidimage ? \Storage::url($order->nationalidimage) : '' }}')">-->
    <!--            <x-inputs.partials.label name="nationalidimage" label="صورة السجل التجارى"></x-inputs.partials.label><br />-->

    <!--            <template x-if="imageUrl">-->
    <!--                <img :src="imageUrl" class="object-cover rounded border border-gray-300 shadow-sm" style="width: 100px; height: 100px;" />-->
    <!--            </template>-->

    <!--            <template x-if="!imageUrl">-->
    <!--                <div class="border rounded border-gray-300 bg-gray-100" style="width: 100px; height: 100px;"></div>-->
    <!--            </template>-->

    <!--            <div class="mt-2">-->
    <!--                <input type="file" name="nationalidimage" id="nationalidimage" @change="fileChosen" class="form-control-file" />-->
    <!--            </div>-->

    <!--            @error('nationalidimage')-->
    <!--            @include('components.inputs.partials.error') @enderror-->
    <!--        </div>-->
    <!--    </x-inputs.group>-->
    <!--</div>-->

    <!--<div class="col-sm-12" dir="rtl">-->
    <!--    <x-inputs.group>-->
    <!--        <div x-data="imageViewer('{{ $editing && $order->receipt_id ? \Storage::url($order->receipt_id) : '' }}')">-->
    <!--            <x-inputs.partials.label name="receipt_id" label="صورة الإيصال"></x-inputs.partials.label><br />-->

    <!--            <template x-if="imageUrl">-->
    <!--                <img :src="imageUrl" class="object-cover rounded border border-gray-300 shadow-sm" style="width: 100px; height: 100px;" />-->
    <!--            </template>-->

    <!--            <template x-if="!imageUrl">-->
    <!--                <div class="border rounded border-gray-300 bg-gray-100" style="width: 100px; height: 100px;"></div>-->
    <!--            </template>-->

    <!--            <div class="mt-2">-->
    <!--                <input type="file" name="receipt_id" id="receipt_id" @change="fileChosen" class="form-control-file" />-->
    <!--            </div>-->

    <!--            @error('receipt_id')-->
    <!--            @include('components.inputs.partials.error') @enderror-->
    <!--        </div>-->
    <!--    </x-inputs.group>-->
    <!--</div>-->
</div>

<div class="row mt-4">
    <div class="col-sm-12 text-left">
        <button type="submit" class="btn btn-primary rounded shadow-sm">حفظ</button>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary rounded shadow-sm">إلغاء</a>
    </div>
</div>
